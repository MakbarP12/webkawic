    <div class="container mx-auto px-4">
    <!-- Hero Section -->
    <div class="hero min-h-[60vh] mb-12" data-aos="fade-up">
        <div class="hero-content text-center">
            <div class="max-w-3xl">
                <h1 class="text-6xl font-bold title-font mb-6 neon-text">
                    PREMIUM ACCOUNTS
                    <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-purple-500 to-pink-500">
                        MARKETPLACE
                    </span>
                </h1>
                <p class="text-xl mb-8 text-gray-300 font-medium">
                    Get instant access to premium gaming, streaming, and software accounts
                </p>
                
                <!-- Search Bar -->
                <div class="form-control w-full max-w-md mx-auto">
                    <div class="input-group">
                        <input 
                            type="text" 
                            placeholder="Search accounts..." 
                            class="input input-bordered input-lg w-full bg-base-100/50 backdrop-blur-sm neon-border text-white placeholder-gray-500"
                            wire:model.live.debounce.300ms="search"
                        />
                        <button class="btn btn-lg btn-neon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap gap-4 mb-8 justify-between items-center" data-aos="fade-up" data-aos-delay="100">
        <div class="flex flex-wrap gap-3">
            <select 
                class="select select-bordered bg-base-100/50 backdrop-blur-sm neon-border font-semibold"
                wire:model.live="category"
            >
                <option value="">All Categories</option>
                @foreach($categories as $slug => $name)
                    <option value="{{ $slug }}">{{ $name }}</option>
                @endforeach
            </select>

            <select 
                class="select select-bordered bg-base-100/50 backdrop-blur-sm neon-border font-semibold"
                wire:model.live="sortBy"
            >
                <option value="latest">Latest</option>
                <option value="price_low">Price: Low to High</option>
                <option value="price_high">Price: High to Low</option>
                <option value="popular">Most Popular</option>
            </select>
        </div>

        <div class="stats shadow bg-base-100/30 backdrop-blur-sm neon-border">
            <div class="stat py-3 px-6">
                <div class="stat-title text-cyan-400 font-bold">Total Products</div>
                <div class="stat-value text-2xl title-font text-white">{{ $products->total() }}</div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
        @forelse($products as $index => $product)
            <div 
                class="card bg-base-100/50 backdrop-blur-sm shadow-xl neon-border card-glow overflow-hidden"
                data-aos="zoom-in"
                data-aos-delay="{{ $index * 50 }}"
                wire:key="product-{{ $product->id }}"
            >
                <!-- Product Image -->
                <figure class="relative h-56 overflow-hidden">
                    @if($product->primaryImage)
                        <img 
                            src="{{ $product->primaryImage->url }}" 
                            alt="{{ $product->title }}"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110"
                        />
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-cyan-600 to-purple-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-white opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                    
                    <!-- Stock Badge -->
                    @if($product->hasAvailableStock())
                        <div class="badge badge-success gap-2 absolute top-3 right-3 pulse-animation font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            IN STOCK
                        </div>
                    @else
                        <div class="badge badge-error gap-2 absolute top-3 right-3 font-bold">
                            OUT OF STOCK
                        </div>
                    @endif

                    <!-- Category Badge -->
                    @if($product->category)
                        <div class="badge badge-primary absolute top-3 left-3 font-bold uppercase">
                            {{ $product->category->name }}
                        </div>
                    @endif
                </figure>

                <div class="card-body p-5">
                    <h2 class="card-title text-lg title-font text-cyan-400">
                        {{ Str::limit($product->title, 40) }}
                    </h2>
                    <p class="text-sm text-gray-400 line-clamp-2">
                        {{ Str::limit($product->description, 80) }}
                    </p>

                    <!-- Specifications -->
                    @if($product->specifications)
                        <div class="flex flex-wrap gap-1 mt-2">
                            @foreach(array_slice($product->specifications, 0, 3) as $key => $value)
                                <div class="badge badge-outline badge-sm text-cyan-400">
                                    {{ is_numeric($key) ? $value : "$key: $value" }}
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="card-actions justify-between items-center mt-4">
                        <div class="text-2xl font-bold title-font text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400">
                            {{ $product->formatted_price }}
                        </div>
                        <a 
                            href="{{ route('product.show', $product->slug) }}" 
                            class="btn btn-sm btn-neon"
                        >
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-2xl font-bold title-font text-gray-500 mb-2">No Products Found</h3>
                <p class="text-gray-600">Try adjusting your search or filters</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="flex justify-center" data-aos="fade-up">
            <div class="join">
                {{ $products->links() }}
            </div>
        </div>
    @endif
</div>