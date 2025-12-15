<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="background: linear-gradient(135deg, #1a1a2e 0%, #222831 100%); border: 1px solid rgba(255,190,51,0.2); border-radius: 20px; overflow: hidden;">
      <!-- Search Header -->
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,190,51,0.2); padding: 20px 25px;">
        <div style="flex: 1; position: relative;">
          <i class="fa fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #ffbe33;"></i>
          <input type="text" id="searchInput" class="form-control" placeholder="Search menu items, categories..." 
            style="background: rgba(255,255,255,0.1); border: none; border-radius: 30px; padding: 12px 20px 12px 45px; color: #fff; font-size: 16px; width: 100%;">
        </div>
        <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 1; margin-left: 15px;">
          <span>&times;</span>
        </button>
      </div>
      
      <!-- Filter Options -->
      <div style="padding: 15px 25px; border-bottom: 1px solid rgba(255,190,51,0.1);">
        <div class="row">
          <div class="col-md-6 mb-2 mb-md-0">
            <select id="searchCategory" class="form-control" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,190,51,0.3); border-radius: 10px; color: #fff; padding: 8px 15px;">
              <option value="">All Categories</option>
              @foreach(\App\Models\Category::where('is_active', true)->get() as $cat)
                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <select id="searchPrice" class="form-control" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,190,51,0.3); border-radius: 10px; color: #fff; padding: 8px 15px;">
              <option value="">Any Price</option>
              <option value="100">Under ₹100</option>
              <option value="200">Under ₹200</option>
              <option value="300">Under ₹300</option>
              <option value="500">Under ₹500</option>
            </select>
          </div>
        </div>
      </div>
      
      <!-- Search Results -->
      <div class="modal-body" style="padding: 20px 25px; max-height: 400px; overflow-y: auto;">
        <div id="searchSuggestions">
          <div id="trendingSection" style="margin-bottom: 20px; display: none;">
            <h6 style="color: #ffbe33; margin-bottom: 15px;"><i class="fa fa-fire mr-2"></i>Trending Items</h6>
            <div id="trendingItems" class="row"></div>
          </div>
          <div id="categoriesSection" style="display: none;">
            <h6 style="color: #ffbe33; margin-bottom: 15px;"><i class="fa fa-th-large mr-2"></i>Categories</h6>
            <div id="categoryTags" style="display: flex; flex-wrap: wrap; gap: 10px;"></div>
          </div>
        </div>
        <div id="searchResults" style="display: none;">
          <div id="categoryResults"></div>
          <div id="menuResults"></div>
        </div>
        <div id="noResults" style="display: none; text-align: center; padding: 40px;">
          <i class="fa fa-search" style="font-size: 50px; color: #666; margin-bottom: 15px; display: block;"></i>
          <p style="color: #999;">No results found. Try different keywords.</p>
        </div>
        <div id="searchLoading" style="display: none; text-align: center; padding: 40px;">
          <i class="fa fa-spinner fa-spin" style="font-size: 30px; color: #ffbe33;"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
#searchModal .modal-content { box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
#searchInput:focus { outline: none; box-shadow: 0 0 0 2px rgba(255,190,51,0.3); }
#searchModal select option { background: #222831; color: #fff; }
.search-item { display: flex; align-items: center; padding: 12px; background: rgba(255,255,255,0.05); border-radius: 12px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s; }
.search-item:hover { background: rgba(255,190,51,0.15); transform: translateX(5px); }
.search-item img { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; margin-right: 15px; }
.search-item-placeholder { width: 60px; height: 60px; background: rgba(255,190,51,0.2); border-radius: 10px; margin-right: 15px; display: flex; align-items: center; justify-content: center; }
.search-item-info h6 { color: #fff; margin: 0 0 5px; font-weight: 600; }
.search-item-info p { color: #999; margin: 0; font-size: 13px; }
.search-item-price { margin-left: auto; color: #ffbe33; font-weight: 700; font-size: 16px; }
.category-tag { background: rgba(255,190,51,0.15); color: #ffbe33; padding: 8px 16px; border-radius: 20px; cursor: pointer; transition: all 0.3s; border: 1px solid rgba(255,190,51,0.3); display: inline-block; }
.category-tag:hover { background: #ffbe33; color: #222; }
.trending-card { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 10px; cursor: pointer; transition: all 0.3s; }
.trending-card:hover { background: rgba(255,190,51,0.15); }
.trending-card img { width: 100%; height: 80px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; }
.trending-card h6 { color: #fff; font-size: 13px; margin: 0; }
.trending-card span { color: #ffbe33; font-size: 12px; font-weight: 600; }
.featured-badge { background: #ffbe33; color: #222; font-size: 10px; padding: 2px 8px; border-radius: 10px; margin-left: 8px; }
</style>
