# 📝 Quick Reference - Responsive Classes

## ✨ Easy-to-Use Classes untuk Template Blade

Salin-paste classes ini ke HTML/Blade template untuk responsive design otomatis.

---

## 🎯 Section Headers - Yang Menyesuaikan Otomatis

```html
<!-- Hero Section -->
<div class="container">
    <h1>Judul Besar</h1>        <!-- Auto scale: 1.5rem mobile → 3.5rem desktop -->
    <p>Deskripsi singkat</p>     <!-- Auto scale: 0.875rem → 1rem+ -->
</div>

<!-- Card Grid - Auto menyesuaikan jumlah kolom -->
<div class="grid grid-2">        <!-- 1 kolom mobile, 2 tablet, auto desktop -->
    <div class="card">Card 1</div>
    <div class="card">Card 2</div>
</div>

<div class="grid grid-3">        <!-- 1 kolom mobile, 2 tablet, 3 desktop -->
    <div class="card">Card 1</div>
    <div class="card">Card 2</div>
    <div class="card">Card 3</div>
</div>

<div class="grid grid-4">        <!-- 1 kolom mobile, 2 tablet, 3 desktop, 4 large -->
    <div class="card">Card 1</div>
    ...
</div>
```

---

## 📱 Responsive Buttons & Forms

```html
<!-- Button dengan responsive padding -->
<button class="btn">Click Me</button>      <!-- Auto padding menyesuaikan -->

<!-- Form input responsif -->
<input type="text" placeholder="Cari..." />  <!-- 44px min height di mobile, 48px+ di desktop -->

<!-- Button dengan full width di mobile -->
<button class="w-full-mobile btn">Submit</button>
```

---

## 🗂️ Responsive Flex & Layout

```html
<!-- Flex column di mobile, baris di tablet -->
<div class="flex flex-col-mobile">
    <aside class="sidebar">Sidebar</aside>
    <main>Content</main>
</div>

<!-- Flex dengan auto spacing -->
<nav class="flex gap-4">
    <a href="#">Link 1</a>
    <a href="#">Link 2</a>
    <a href="#">Link 3</a>
</nav>
```

---

## 🎨 Responsive Text & Spacing

```html
<!-- Text otomatis scale -->
<h2>Medium Heading</h2>          <!-- 1.25rem mobile → 2.75rem desktop -->
<h3>Small Heading</h3>            <!-- 1.1rem mobile → 2.25rem desktop -->

<!-- Spacing yang responsive -->
<div class="pt-4 pb-4 px-4">      <!-- Padding berkurang di mobile -->
    Content dengan margin responsive
</div>

<div class="my-4 mx-4">           <!-- Margin berkurang di mobile -->
    Lagi content
</div>
```

---

## 👁️ Visibility Classes

```html
<!-- Hidden di mobile, visible di tablet+ -->
<div class="hide-mobile">
    Desktop only content
</div>

<!-- Show only pada small screens -->
<div class="sm:hidden">
    Large screen content
</div>

<!-- Show only pada medium+ screens -->
<div class="md:hidden">
    Very large screen content
</div>
```

---

## 🎯 Image Responsiveness

```html
<!-- Image yang responsive -->
<img src="..." alt="..." class="w-full" />  <!-- 100% width, auto height -->

<!-- Picture dengan breakpoints -->
<picture>
    <source media="(max-width: 767px)" srcset="small.jpg" />
    <source media="(max-width: 1023px)" srcset="medium.jpg" />
    <img src="large.jpg" alt="Responsive" class="w-full" />
</picture>

<!-- Lazy loaded image -->
<img src="..." alt="..." loading="lazy" class="w-full" />
```

---

## 🎪 Product/Card Grid Examples

```html
<!-- Marketplace Grid (auto responsive) -->
<div class="grid gap-4">
    @forelse($products as $product)
        <div class="card">
            <figure>
                <img src="{{ $product->image }}" alt="" class="w-full h-48 object-cover" />
            </figure>
            <div class="card-body">
                <h3>{{ $product->name }}</h3>
                <p>{{ $product->description }}</p>
                
                <div class="card-actions">
                    <button class="btn">Detail</button>
                </div>
            </div>
        </div>
    @empty
        <p>Tidak ada produk</p>
    @endforelse
</div>

<!-- Note: grid-2, grid-3, grid-4 classes handle column computation -->
```

---

## 🚀 Navigation Responsive

```html
<!-- Mobile-friendly navbar -->
<nav class="navbar">
    <div class="flex-1">
        <a class="btn btn-ghost">Logo</a>
    </div>
    <div class="flex-none gap-2">
        <a class="btn">Link 1</a>
        <a class="btn">Link 2</a>
    </div>
</nav>

<!-- Dropdown menu (DaisyUI) -->
<div class="dropdown dropdown-end">
    <button class="btn">Menu</button>
    <ul class="dropdown-content menu">
        <li><a href="#">Option 1</a></li>
        <li><a href="#">Option 2</a></li>
    </ul>
</div>
```

---

## 💬 Modal/Dialog Responsive

```html
<!-- Modal yang responsive -->
<dialog class="modal">
    <div class="modal-box w-11/12 max-w-md">  <!-- Responsive width -->
        <h3 class="font-bold text-lg">Dialog Title</h3>
        <p class="py-4">Content goes here</p>
        
        <div class="modal-action">
            <button class="btn">Close</button>
            <button class="btn btn-primary">Save</button>
        </div>
    </div>
</dialog>

<!-- Hero dengan responsive image -->
<div class="hero" style="background-image: url(...);">
    <div class="hero-content text-center">
        <div class="max-w-md">
            <h1 class="text-5xl font-bold">Hello</h1>
            <p class="py-6">Responsive text</p>
            <button class="btn btn-primary">Get Started</button>
        </div>
    </div>
</div>
```

---

## 🎬 Combined Examples

### E-Commerce Product Card
```html
<div class="grid grid-3 gap-4 md:gap-6 lg:gap-8">
    <div class="card shadow-md hover:shadow-lg transition">
        <figure class="h-48 md:h-56 overflow-hidden">
            <img src="{{ $image }}" alt="" class="w-full h-full object-cover" />
        </figure>
        
        <div class="card-body">
            <h2 class="card-title">{{ $title }}</h2>
            
            <p class="text-sm md:text-base text-gray-600">
                {{ Str::limit($desc, 80) }}
            </p>
            
            <div class="card-actions justify-between mt-4">
                <span class="text-lg md:text-xl font-bold">
                    Rp {{ number_format($price) }}
                </span>
                <button class="btn btn-sm md:btn-md">Beli</button>
            </div>
        </div>
    </div>
</div>
```

### Dashboard Layout
```html
<div class="flex flex-col lg:flex-row gap-4 lg:gap-8">
    <!-- Sidebar - Hide di mobile -->
    <aside class="w-full lg:w-64 hide-mobile">
        <div class="card">
            <div class="card-body">
                <!-- Sidebar content -->
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="flex-1">
        <div class="grid grid-2 lg:grid-4 gap-4">
            <!-- Stats cards -->
        </div>
    </main>
</div>
```

### Form Layout
```html
<form class="space-y-4">
    <div>
        <label class="label">
            <span class="label-text">Nama</span>
        </label>
        <input type="text" placeholder="John Doe" class="input input-bordered w-full" />
    </div>
    
    <div class="grid grid-2 gap-4">
        <div>
            <label class="label"><span class="label-text">Email</span></label>
            <input type="email" class="input input-bordered w-full" />
        </div>
        <div>
            <label class="label"><span class="label-text">Phone</span></label>
            <input type="tel" class="input input-bordered w-full" />
        </div>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-2 justify-end">
        <button type="reset" class="btn btn-ghost">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>
```

---

## 🎭 DaisyUI Integration

Semua classes di atas kompatibel dengan DaisyUI:

```html
<!-- Button variants -->
<button class="btn">Default</button>
<button class="btn btn-primary">Primary</button>
<button class="btn btn-secondary">Secondary</button>
<button class="btn btn-ghost">Ghost</button>

<!-- Sizes (responsive) -->
<button class="btn btn-xs">X-Small</button>
<button class="btn btn-sm">Small</button>
<button class="btn">Default</button>
<button class="btn btn-lg">Large</button>

<!-- States -->
<button class="btn loading">Loading</button>
<button class="btn" disabled>Disabled</button>
<button class="btn active">Active</button>

<!-- Alert responsive -->
<div class="alert alert-info gap-2 flex-col md:flex-row">
    <svg class="w-6 h-6"/>
    <div>
        <h3 class="font-bold">Info!</h3>
        <div class="text-sm">Alert content</div>
    </div>
</div>
```

---

## 📊 Tailwind Responsive Prefixes (Built-in)

```html
<!-- Tailwind bawaan responsive prefixes (sm:, md:, lg:, xl:, 2xl:) -->

<!-- Text alignment -->
<p class="text-left md:text-center lg:text-right">
    Text alignment responsive
</p>

<!-- Display -->
<div class="hidden md:block">Show on tablet+</div>
<div class="block md:hidden">Hide on tablet+</div>

<!-- Width -->
<div class="w-full md:w-1/2 lg:w-1/3">
    Responsive width
</div>

<!-- Grid columns (Tailwind native) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div>Column 1</div>
    <div>Column 2</div>
    <div>Column 3</div>
    <div>Column 4</div>
</div>

<!-- Padding responsive -->
<div class="p-4 md:p-6 lg:p-8">
    Content dengan padding responsive
</div>
```

---

## 🔥 Tip & Tricks

1. **Mobile-First:** Selalu mulai dari mobile, tambah md:, lg: untuk bigger screens
2. **Use Tailwind:** Gunakan Tailwind classes untuk flexibility maksimal
3. **Test Everywhere:** Test di mobile, tablet, desktop, dan zoom modes
4. **Performance:** Lazy load images untuk performa lebih baik
5. **Accessibility:** Selalu ada focus state dan min touch target 48x48px

---

## 🎯 Common Breakpoints Reference

```
Mobile:     < 480px   (phone kecil)
Tablet:    480-1023px (medium & large phones, tablets)
Desktop:  1024-1279px (laptop & small desktop)
XL:       1280px+     (desktop besar)
```

---

**Pro Tip:** Buka aplikasi di DevTools toggle responsive mode (`Ctrl+Shift+M`) dan test dengan zoom shortcuts untuk memastikan semua berfungsi sempurna!
