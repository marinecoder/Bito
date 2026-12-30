<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?> — <?php echo e($settings->site_name ?? config('app.name')); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Sora:wght@300;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['DM Sans', 'system-ui', 'sans-serif'],
                    sora: ['Sora', 'sans-serif'],
                },
                colors: {
                    acc:   '#00d49a',
                    blue2: '#6e8efb',
                    grn:   '#00d47c',
                    red2:  '#ff4560',
                    ylw:   '#f5c542',
                    c1:    '#111111',
                    c2:    '#161616',
                    c3:    '#1a1a1a',
                    bd:    '#1e1e1e',
                    bd2:   '#2a2a2a',
                },
            },
        },
    }
    </script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { background: #000; color: #aaa; font-family: 'DM Sans', sans-serif; -webkit-font-smoothing: antialiased; min-height: 100vh; }
    </style>
    <?php echo $__env->make('partials.theme-head', ['defaultTheme' => 'dark'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px">
<script>if(document.documentElement.getAttribute('data-theme')==='light'){document.body.classList.add('light-mode');}</script>

    <div style="width:100%;max-width:420px;text-align:center">

        
        <div style="display:inline-flex;align-items:center;justify-content:center;width:72px;height:72px;border-radius:18px;background:#111;border:1px solid #1e1e1e;margin-bottom:28px;font-size:1.8rem">
            <?php echo $__env->yieldContent('icon'); ?>
        </div>

        
        <div class="font-sora" style="font-size:5rem;font-weight:700;color:#fff;line-height:1;letter-spacing:-.03em;margin-bottom:10px">
            <?php echo $__env->yieldContent('code'); ?>
        </div>

        
        <div style="font-size:1.05rem;font-weight:500;color:#fff;margin-bottom:10px">
            <?php echo $__env->yieldContent('title'); ?>
        </div>

        
        <p style="font-size:.88rem;color:#555;line-height:1.65;margin-bottom:32px;max-width:340px;margin-left:auto;margin-right:auto">
            <?php echo $__env->yieldContent('message'); ?>
        </p>

        
        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
            <a href="<?php echo e(url()->previous()); ?>"
               style="display:inline-flex;align-items:center;gap:8px;padding:13px 22px;border-radius:12px;background:#111;border:1px solid #1e1e1e;color:#aaa;font-size:.88rem;font-weight:500;text-decoration:none;transition:border-color .15s"
               onmouseover="this.style.borderColor='#2a2a2a';this.style.color='#fff'"
               onmouseout="this.style.borderColor='#1e1e1e';this.style.color='#aaa'">
                <i class="fa-solid fa-arrow-left" style="font-size:.8rem"></i> Go Back
            </a>
            <a href="<?php echo e(url('/')); ?>"
               style="display:inline-flex;align-items:center;gap:8px;padding:13px 22px;border-radius:12px;background:#4a6cf7;color:#fff;font-size:.88rem;font-weight:500;text-decoration:none;opacity:1;transition:opacity .15s"
               onmouseover="this.style.opacity='.88'"
               onmouseout="this.style.opacity='1'">
                <i class="fa-solid fa-house" style="font-size:.8rem"></i> Home
            </a>
        </div>

        
        <div style="margin-top:40px;padding-top:20px;border-top:1px solid #111">
            <p style="font-size:.72rem;color:#333;letter-spacing:.07em;text-transform:uppercase">
                <?php echo e($settings->site_name ?? config('app.name')); ?>

            </p>
        </div>
    </div>

    <?php echo $__env->make('partials.theme-toggle', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH /home/bitonomy/public_html/resources/views/errors/minimal.blade.php ENDPATH**/ ?>