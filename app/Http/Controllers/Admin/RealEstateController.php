<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RealEstateProperty;
use App\Models\RealEstateInvestment;
use App\Models\User;
use App\Models\Tp_Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class RealEstateController extends Controller
{
    // ── Property Listing ────────────────────────────

    public function index()
    {
        $properties = RealEstateProperty::latest()->paginate(20);
        $title = 'Real Estate Properties';
        $stats = [
            'total'    => RealEstateProperty::count(),
            'active'   => RealEstateProperty::where('status', 'active')->count(),
            'inactive' => RealEstateProperty::where('status', 'inactive')->count(),
            'invested' => RealEstateInvestment::where('status', 'active')->count(),
        ];
        return view('admin.real-estate.index', compact('properties', 'title', 'stats'));
    }

    // ── Create ───────────────────────────────────────

    public function create()
    {
        $title = 'Add New Property';
        return view('admin.real-estate.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'location'           => 'required|string|max:255',
            'description'        => 'nullable|string',
            'image'              => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'room_images.*'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'property_value'     => 'required|string|max:100',
            'roi_percentage'     => 'required|numeric|min:0|max:999',
            'total_tokens'       => 'required|integer|min:1',
            'token_price'        => 'required|numeric|min:0',
            'min_investment'     => 'required|numeric|min:0',
            'max_investment'     => 'required|numeric|min:0',
            'increment_interval' => 'required|in:Daily,Weekly,Monthly,Hourly',
            'increment_type'     => 'required|in:Percentage,Fixed',
            'increment_amount'   => 'required|numeric|min:0',
            'expiration_days'    => 'required|integer|min:1',
            'tag'                => 'nullable|in:HOT,NEW,TOP',
            'status'             => 'required|in:active,inactive',
            'features'           => 'nullable|array',
            'features.*'         => 'nullable|string|max:100',
        ]);

        // Store main image
        $imagePath = $request->file('image')->store('real-estate', 'public');

        // Store room gallery images
        $roomImages = [];
        if ($request->hasFile('room_images')) {
            $labels = $request->input('room_labels', []);
            foreach ($request->file('room_images') as $i => $file) {
                $path = $file->store('real-estate/rooms', 'public');
                $roomImages[] = [
                    'label' => $labels[$i] ?? 'Room ' . ($i + 1),
                    'url'   => $path,
                ];
            }
        }

        // Clean features array
        $features = array_values(array_filter($request->input('features', []), fn ($f) => !empty(trim($f))));

        RealEstateProperty::create([
            'name'               => $request->name,
            'location'           => $request->location,
            'description'        => $request->description,
            'image'              => $imagePath,
            'images'             => $roomImages ?: null,
            'features'           => $features ?: null,
            'property_value'     => $request->property_value,
            'roi_percentage'     => $request->roi_percentage,
            'total_tokens'       => $request->total_tokens,
            'tokens_sold'        => 0,
            'token_price'        => $request->token_price,
            'min_investment'     => $request->min_investment,
            'max_investment'     => $request->max_investment,
            'increment_interval' => $request->increment_interval,
            'increment_type'     => $request->increment_type,
            'increment_amount'   => $request->increment_amount,
            'expiration_days'    => $request->expiration_days,
            'tag'                => $request->tag,
            'status'             => $request->status,
        ]);

        return redirect()->route('admin.realestate.index')->with('success', 'Property created successfully.');
    }

    // ── Edit / Update ────────────────────────────────

    public function edit($id)
    {
        $property = RealEstateProperty::findOrFail($id);
        $title = 'Edit Property';
        return view('admin.real-estate.edit', compact('property', 'title'));
    }

    public function update(Request $request, $id)
    {
        $property = RealEstateProperty::findOrFail($id);

        $request->validate([
            'name'               => 'required|string|max:255',
            'location'           => 'required|string|max:255',
            'description'        => 'nullable|string',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'room_images.*'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'property_value'     => 'required|string|max:100',
            'roi_percentage'     => 'required|numeric|min:0|max:999',
            'total_tokens'       => 'required|integer|min:1',
            'token_price'        => 'required|numeric|min:0',
            'min_investment'     => 'required|numeric|min:0',
            'max_investment'     => 'required|numeric|min:0',
            'increment_interval' => 'required|in:Daily,Weekly,Monthly,Hourly',
            'increment_type'     => 'required|in:Percentage,Fixed',
            'increment_amount'   => 'required|numeric|min:0',
            'expiration_days'    => 'required|integer|min:1',
            'tag'                => 'nullable|in:HOT,NEW,TOP',
            'status'             => 'required|in:active,inactive',
            'features'           => 'nullable|array',
            'features.*'         => 'nullable|string|max:100',
        ]);

        // Replace main image if new one uploaded
        if ($request->hasFile('image')) {
            if ($property->image) {
                Storage::disk('public')->delete($property->image);
            }
            $property->image = $request->file('image')->store('real-estate', 'public');
        }

        // Replace room images if new ones uploaded
        if ($request->hasFile('room_images')) {
            // Delete old room images
            if ($property->images) {
                foreach ($property->images as $old) {
                    Storage::disk('public')->delete($old['url']);
                }
            }
            $labels = $request->input('room_labels', []);
            $roomImages = [];
            foreach ($request->file('room_images') as $i => $file) {
                $path = $file->store('real-estate/rooms', 'public');
                $roomImages[] = [
                    'label' => $labels[$i] ?? 'Room ' . ($i + 1),
                    'url'   => $path,
                ];
            }
            $property->images = $roomImages;
        }

        $features = array_values(array_filter($request->input('features', []), fn ($f) => !empty(trim($f))));

        $property->fill([
            'name'               => $request->name,
            'location'           => $request->location,
            'description'        => $request->description,
            'features'           => $features ?: $property->features,
            'property_value'     => $request->property_value,
            'roi_percentage'     => $request->roi_percentage,
            'total_tokens'       => $request->total_tokens,
            'token_price'        => $request->token_price,
            'min_investment'     => $request->min_investment,
            'max_investment'     => $request->max_investment,
            'increment_interval' => $request->increment_interval,
            'increment_type'     => $request->increment_type,
            'increment_amount'   => $request->increment_amount,
            'expiration_days'    => $request->expiration_days,
            'tag'                => $request->tag,
            'status'             => $request->status,
        ]);
        $property->save();

        return redirect()->route('admin.realestate.index')->with('success', 'Property updated successfully.');
    }

    // ── Delete ───────────────────────────────────────

    public function destroy($id)
    {
        $property = RealEstateProperty::findOrFail($id);

        // Cancel active investments & return capital
        $activeInvestments = RealEstateInvestment::where('property_id', $id)
            ->where('status', 'active')
            ->with('user')
            ->get();

        foreach ($activeInvestments as $inv) {
            if ($inv->user) {
                User::where('id', $inv->user_id)
                    ->increment('account_bal', $inv->amount);

                Tp_Transaction::create([
                    'user'   => $inv->user_id,
                    'plan'   => $property->name,
                    'amount' => $inv->amount,
                    'type'   => 'Real Estate Capital Returned',
                ]);
            }
            $inv->update(['status' => 'cancelled']);
        }

        // Delete images
        if ($property->image) {
            Storage::disk('public')->delete($property->image);
        }
        if ($property->images) {
            foreach ($property->images as $room) {
                Storage::disk('public')->delete($room['url']);
            }
        }

        $property->delete();

        return redirect()->route('admin.realestate.index')->with('success', 'Property deleted and active investors have been refunded.');
    }

    // ── All Investments ──────────────────────────────

    public function investments(Request $request)
    {
        $query = RealEstateInvestment::with(['property', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        $investments = $query->paginate(25);
        $properties  = RealEstateProperty::orderBy('name')->get(['id', 'name']);
        $title = 'Real Estate Investments';

        $stats = [
            'total'    => RealEstateInvestment::count(),
            'active'   => RealEstateInvestment::where('status', 'active')->count(),
            'expired'  => RealEstateInvestment::where('status', 'expired')->count(),
            'profit'   => RealEstateInvestment::sum('profit_earned'),
        ];

        return view('admin.real-estate.investments', compact('investments', 'properties', 'title', 'stats'));
    }
}
