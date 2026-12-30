# Plan: Real Estate Investment Module

## TL;DR
Add a full Real Estate Investment module mirroring the existing investment plan module. Admin creates unlimited property listings with images (main + room gallery). Users invest via account balance, earn automatic periodic ROI via the existing `/allcron` cron system. The user-facing UI matches the provided `realestate.php` design (dark theme, property cards, photo gallery sheet, invest modal).

---

## Phase 1: Database Layer

**Step 1** — Migration: `create_real_estate_properties_table`
Columns: `id`, `name`, `location`, `description`, `image` (string, main photo path), `images` (JSON, array of {label, url} room photos), `property_value` (string, display), `roi_percentage` (decimal 5,2), `total_tokens` (integer), `token_price` (decimal 15,2), `min_investment` (decimal 15,2), `max_investment` (decimal 15,2), `increment_interval` (enum: Daily/Weekly/Monthly/Hourly), `increment_type` (enum: Percentage/Fixed), `increment_amount` (decimal 10,4), `expiration_days` (integer), `tag` (string nullable: HOT/NEW/TOP), `features` (JSON e.g. beds/baths/sqft), `status` (string default 'active'), `tokens_sold` (integer default 0), `timestamps`

**Step 2** — Migration: `create_real_estate_investments_table`
Columns: `id`, `user_id` (FK users), `property_id` (FK real_estate_properties), `amount` (decimal 15,2), `tokens` (integer), `profit_earned` (decimal 15,2 default 0), `status` (string: active/expired/cancelled, default 'active'), `last_growth` (datetime nullable), `activated_at` (datetime), `expire_date` (datetime), `timestamps`

---

## Phase 2: Models

**Step 3** — `app/Models/RealEstateProperty.php`
- Fillable: all property columns
- Casts: `images` → array, `features` → array, `roi_percentage`/`token_price`/`min_investment`/`max_investment`/`increment_amount` → float, `total_tokens`/`tokens_sold`/`expiration_days` → integer, `status` cast
- Relationships: `investments()` → hasMany RealEstateInvestment
- Scope: `scopeActive($query)` — where status = 'active'

**Step 4** — `app/Models/RealEstateInvestment.php`
- Fillable: all investment columns
- Casts: `amount`/`profit_earned` → float, `tokens` → integer, `last_growth`/`activated_at`/`expire_date` → datetime
- Relationships: `property()` → belongsTo RealEstateProperty, `user()` → belongsTo User

---

## Phase 3: Admin Panel

**Step 5** — Admin Controller: `app/Http/Controllers/Admin/RealEstateController.php`
Methods mirroring PreIpoController/NftController pattern:
- `index()` — list all properties (paginated), pass to view
- `create()` — return create form view
- `store(Request $request)` — validate, store main image to `real-estate/` public disk, store room images array (up to 6) to `real-estate/rooms/`, create RealEstateProperty, redirect with success
- `edit($id)` — return edit form view with property
- `update(Request $request, $id)` — validate, swap images if new ones uploaded (delete old with `Storage::disk('public')->delete()`), update record
- `destroy($id)` — delete property + cascade cancel active user investments (return capital), delete images from storage
- `investments()` — list all RealEstateInvestment records with user/property eager loading

Validation rules for store/update:
- `name` required string max:255
- `location` required string
- `description` required string
- `image` required (store)|nullable (update)|image|mimes:jpeg,png,jpg,webp|max:5120
- `room_images.*` nullable|image|mimes:jpeg,png,jpg,webp|max:5120
- `property_value` required string
- `roi_percentage` required numeric min:0
- `total_tokens` required integer min:1
- `token_price` required numeric min:0
- `min_investment` required numeric
- `max_investment` required numeric
- `increment_interval` required in:Daily,Weekly,Monthly,Hourly
- `increment_type` required in:Percentage,Fixed
- `increment_amount` required numeric
- `expiration_days` required integer min:1
- `tag` nullable in:HOT,NEW,TOP
- `features` nullable array (beds, baths, sqft fields)
- `status` required in:active,inactive

**Step 6** — Admin Views (`resources/views/admin/RealEstate/`):
- `index.blade.php` — property grid with image thumbnails, edit/delete/view investments actions
- `create.blade.php` — form with all fields; multiple file input for room images (up to 6); preview JS
- `edit.blade.php` — same form pre-filled; shows existing images; can replace individual room images
- `investments.blade.php` — table of all user investments with status, profit earned, user name

---

## Phase 4: Admin Routes

**Step 7** — Add to `routes/admin/web.php`:
- `GET /dashboard/real-estate` → `RealEstateController@index` (name: `admin.realestate.index`)
- `GET /dashboard/real-estate/create` → `RealEstateController@create` (name: `admin.realestate.create`)
- `POST /dashboard/real-estate` → `RealEstateController@store` (name: `admin.realestate.store`)
- `GET /dashboard/real-estate/{id}/edit` → `RealEstateController@edit` (name: `admin.realestate.edit`)
- `POST /dashboard/real-estate/{id}` → `RealEstateController@update` (name: `admin.realestate.update`)
- `GET /dashboard/real-estate/{id}/delete` → `RealEstateController@destroy` (name: `admin.realestate.destroy`)
- `GET /dashboard/real-estate/investments` → `RealEstateController@investments` (name: `admin.realestate.investments`)

---

## Phase 5: User Controller & Livewire

**Step 8** — User Controller: `app/Http/Controllers/User/UserRealEstateController.php`
- `invest(Request $request)` — validate property_id + amount (within min/max). Debit user.account_bal. Calculate tokens = floor(amount / token_price). Increment property.tokens_sold. Create RealEstateInvestment (status=active, activated_at=now, expire_date=now+expiration_days, last_growth=now). Create Tp_Transaction (type='Real Estate Investment'). Send notification. Return success.
- `cancel($id)` — validate ownership + active status. Return capital (account_bal += amount). Mark status='cancelled'. Tp_Transaction type='Real Estate Cancellation'. Send notification.

**Step 9** — Livewire Component: `app/Http/Livewire/User/RealEstateInvest.php`
Properties: `$propertyId`, `$amount`, `$property`, `$disabled`
Methods: `mount($propertyId)`, `setAmount($val)`, `invest()` (calls UserRealEstateController logic or direct invest)
View: `resources/views/livewire/user/real-estate-invest.blade.php` — amount input, balance display, confirm button

---

## Phase 6: User Views

**Step 10** — User Views:
- `resources/views/user/real-estate.blade.php` — port of the provided `realestate.php` design:
  - Property cards grid using `$properties` (active RealEstateProperty collection)
  - Tag badges (HOT/NEW/TOP)
  - Gallery modal sheet (JS uses property.images JSON)
  - "Invest Now" triggers Livewire invest component or JS modal
  - Room photos carousel in sheet
- `resources/views/user/my-real-estate.blade.php` — user's active/past investments table:
  - Columns: property name, invested amount, tokens owned, profit earned, status, expire date
  - Cancel button for active investments

---

## Phase 7: User Routes

**Step 11** — Add to `routes/user/web.php` under `check.module:real_estate` middleware:
- `GET /dashboard/real-estate` → `ViewsController@realEstate` (name: `realestate`)
- `GET /dashboard/my-real-estate` → `ViewsController@myRealEstate` (name: `myrealestate`)
- `POST /dashboard/real-estate/invest` → `UserRealEstateController@invest` (name: `realestate.invest`)
- `GET /dashboard/real-estate/cancel/{id}` → `UserRealEstateController@cancel` (name: `realestate.cancel`)

---

## Phase 8: Profit Distribution

**Step 12** — Add `realEstateRoi()` method to `app/Http/Controllers/AutoTaskController.php`:
Mirror of `automaticRoi()` exactly, but for `RealEstateInvestment`:
- Fetch all where status='active' with property + user eager loading
- For each investment:
  - Calculate next drop time based on property.increment_interval
  - Calculate ROI: if Percentage → (amount × increment_amount) / 100; if Fixed → increment_amount
  - Check: current_time ≤ expire_date AND user.trade_mode='on' AND current_time ≥ last_growth
  - Apply: user.roi += roi, user.account_bal += roi, create Tp_Transaction (type='Real Estate ROI'), update investment.last_growth + profit_earned
  - If expired: mark status='expired', optionally return capital (settings.return_capital), create Tp_Transaction (type='Real Estate Capital Return'), send notification

**Step 13** — Hook `realEstateRoi()` into the existing `/allcron` dispatch in `AutoTaskController` (wherever `automaticRoi()` is called, add `$this->realEstateRoi()` alongside it).

---

## Phase 9: Module Toggle

**Step 14** — Add `'real_estate'` to the `$allowed` array in `app/Http/Livewire/Admin/SoftwareModule.php`.

---

## Phase 10: ViewsController Methods

**Step 15** — Add to `app/Http/Controllers/User/ViewsController.php`:
- `realEstate()` — fetches active RealEstateProperty records, returns view with `$properties`
- `myRealEstate()` — fetches auth user's RealEstateInvestment records with property, returns view with investments + totals (totalInvested, totalProfit, activeCount)

---

## Phase 11: Navigation

**Step 16** — Add "Real Estate" link to user sidebar navigation blade (find the nav partial used by the user dashboard and insert a menu item pointing to route `realestate`, gated by module check).

---

## Relevant Files (Critical References)

### Templates to mirror:
- `app/Http/Controllers/Admin/NftController.php` — image upload CRUD pattern
- `app/Http/Controllers/Admin/PreIpoController.php` — plan creation with image
- `app/Http/Controllers/Admin/InvPlanController.php` — plan CRUD
- `app/Http/Controllers/User/UserInvPlanController.php` — invest/cancel flow
- `app/Http/Controllers/AutoTaskController.php` — `automaticRoi()` method
- `app/Http/Livewire/User/InvestmentPlan.php` — Livewire invest component
- `app/Http/Livewire/Admin/SoftwareModule.php` — module toggle list
- `app/Models/User_plans.php` — investment record model pattern
- `app/Models/Plans.php` — plan model pattern

### Files to modify:
- `routes/admin/web.php` — add admin routes
- `routes/user/web.php` — add user routes
- `app/Http/Controllers/AutoTaskController.php` — add realEstateRoi()
- `app/Http/Controllers/User/ViewsController.php` — add realEstate() + myRealEstate()
- `app/Http/Livewire/Admin/SoftwareModule.php` — add real_estate module key
- User nav sidebar blade (find exact file path)

### Files to create:
- `database/migrations/..._create_real_estate_properties_table.php`
- `database/migrations/..._create_real_estate_investments_table.php`
- `app/Models/RealEstateProperty.php`
- `app/Models/RealEstateInvestment.php`
- `app/Http/Controllers/Admin/RealEstateController.php`
- `app/Http/Controllers/User/UserRealEstateController.php`
- `app/Http/Livewire/User/RealEstateInvest.php`
- `resources/views/admin/RealEstate/index.blade.php`
- `resources/views/admin/RealEstate/create.blade.php`
- `resources/views/admin/RealEstate/edit.blade.php`
- `resources/views/admin/RealEstate/investments.blade.php`
- `resources/views/user/real-estate.blade.php`
- `resources/views/user/my-real-estate.blade.php`
- `resources/views/livewire/user/real-estate-invest.blade.php`

---

## Verification
1. Run `php artisan migrate` — both tables created without errors
2. Admin can navigate to Real Estate in admin panel, create a property with main image + 6 room images
3. Property appears on user `/dashboard/real-estate` with correct card layout + gallery
4. User can invest → account_bal debited, investment record created
5. Trigger `/allcron?token={CRON_SECRET}` → ROI credited to user account_bal + transaction logged
6. Investment expires → capital returned, status = 'expired'
7. Admin can toggle real_estate module on/off from Software Modules page
8. `php artisan test` runs without breaking existing tests

---

## Decisions / Scope
- **Included**: property CRUD with multi-image upload, user invest/cancel, periodic ROI, module toggle, admin investments view, user portfolio view
- **Excluded**: secondary market token trading between users, on-chain tokenization, per-room separate pricing, KYC gate specific to real estate
- **Token concept**: Simplified — tokens are a display metric. Amount invested / token_price = tokens owned (integer). Stored on investment record for display purposes only.
- **Room images**: Stored as JSON array in `images` column of property table. Admin uploads up to 6 images at create time. Update can replace images.
- **Capital return on expiry**: Controlled by existing `settings.return_capital` flag (same as investment plans).
