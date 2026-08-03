@extends('Backend.layout.master')

@section('contents')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                         <div>
                              <form action="{{ route('admin.property.store') }}" method="POST" enctype="multipart/form-data">
                                   @csrf

                              @if($errors->any())
                                   <div class="alert alert-danger">
                                        <ul class="mb-0">
                                             @foreach($errors->all() as $e)
                                                  <li>{{ $e }}</li>
                                             @endforeach
                                        </ul>
                                   </div>
                              @endif

                              {{-- IMAGE UPLOAD SECTION --}}
                              <div class="card">
                                   <div class="card-header d-flex align-items-center justify-content-between">
                                        <h4 class="card-title mb-0">Property Photos</h4>
                                        <small class="text-muted">Upload up to 5 images (max 5MB each)</small>
                                   </div>
                                   <div class="card-body">
                                        <div class="mb-3">
                                             <label for="property-images" class="form-label">Upload Photos</label>
                                             <input type="file" name="images[]" id="property-images" multiple accept=".jpg,.jpeg,.png"
                                                  class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
                                             @error('images')
                                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                             @enderror
                                             @error('images.*')
                                                  <div class="invalid-feedback d-block">{{ $message }}</div>
                                             @enderror
                                        </div>
                                        <div id="image-preview" class="d-flex gap-2" style="overflow-x:auto; padding-bottom:8px;"></div>
                                   </div>
                              </div>


                              {{-- PROPERTY INFORMATION --}}
                              <div class="card">
                                   <div class="card-header">
                                        <h4 class="card-title">Property Information</h4>
                                   </div>
                                   <div class="card-body">
                                        <div class="row">
                                             <div class="col-lg-6">
                                                  <div class="mb-3">
                                                       <label for="property-title" class="form-label">Property Title</label>
                                                       <input type="text" id="property-title" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter property title" value="{{ old('title') }}">
                                                       @error('title')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                       @enderror
                                                  </div>
                                             </div>
                                             <div class="col-lg-6">
                                                  <label for="property-type" class="form-label">Property Type</label>
                                                  <select class="form-control @error('type') is-invalid @enderror" id="property-type" name="type" data-choices data-choices-groups data-placeholder="Select Type">
                                                       <option value="">Select Type</option>
                                                       <option value="Sale" {{ old('type') == 'Sale' ? 'selected' : '' }}>For Sale (Buy)</option>
                                                       <option value="Rent" {{ old('type') == 'Rent' ? 'selected' : '' }}>For Rent</option>
                                                       <option value="Land" {{ old('type') == 'Land' ? 'selected' : '' }}>Land</option>
                                                       <option value="Condo" {{ old('type') == 'Condo' ? 'selected' : '' }}>Condo</option>
                                                       <option value="Apartment" {{ old('type') == 'Apartment' ? 'selected' : '' }}>Apartment</option>
                                                  </select>
                                                  @error('type')
                                                       <div class="invalid-feedback d-block">{{ $message }}</div>
                                                  @enderror
                                             </div>

                                             <div class="col-lg-12">
                                                  <div class="mb-3">
                                                       <label for="property-description" class="form-label">Description</label>
                                                       <textarea class="form-control @error('description') is-invalid @enderror" id="property-description" name="description" rows="4" placeholder="Enter property description">{{ old('description') }}</textarea>
                                                       @error('description')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                       @enderror
                                                  </div>
                                             </div>

                                             <div class="col-lg-4">
                                                  <label for="property-price" class="form-label">Price ($)</label>
                                                  <div class="input-group mb-3">
                                                       <span class="input-group-text fs-20 px-2 py-0"><i class="ri-money-dollar-circle-line"></i></span>
                                                       <input type="number" step="0.01" id="property-price" name="price" class="form-control @error('price') is-invalid @enderror" placeholder="0.00" value="{{ old('price') }}">
                                                       @error('price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                                  </div>
                                             </div>
                                             <div class="col-lg-4">
                                                  <label for="property-bedrooms" class="form-label">Bedrooms</label>
                                                  <div class="input-group mb-3">
                                                       <span class="input-group-text fs-20"><iconify-icon icon="solar:bed-broken" class="align-middle"></iconify-icon></span>
                                                       <input type="number" id="property-bedrooms" name="bedrooms" class="form-control" placeholder="0" value="{{ old('bedrooms') }}">
                                                  </div>
                                             </div>
                                             <div class="col-lg-4">
                                                  <label for="property-bathrooms" class="form-label">Bathrooms</label>
                                                  <div class="input-group mb-3">
                                                       <span class="input-group-text fs-20"><iconify-icon icon="solar:bath-broken" class="align-middle"></iconify-icon></span>
                                                       <input type="number" id="property-bathrooms" name="bathrooms" class="form-control" placeholder="0" value="{{ old('bathrooms') }}">
                                                  </div>
                                             </div>
                                             <div class="col-lg-4">
                                                  <label for="property-area" class="form-label">Area (sqft)</label>
                                                  <div class="input-group mb-3">
                                                       <span class="input-group-text fs-20"><iconify-icon icon="solar:scale-broken" class="align-middle"></iconify-icon></span>
                                                       <input type="text" id="property-area" name="area" class="form-control" placeholder="e.g. 1500" value="{{ old('area') }}">
                                                  </div>
                                             </div>
                                              <div class="col-lg-6">
                                                   <div class="mb-3">
                                                        <label for="property-location" class="form-label">Location</label>
                                                        <input type="text" class="form-control" id="property-location" name="location" placeholder="Enter property location/address" value="{{ old('location') }}">
                                                   </div>
                                              </div>
                                              <div class="col-lg-6">
                                                   <div class="mb-3">
                                                        <label for="property-video" class="form-label">YouTube Video Link</label>
                                                        <input type="url" class="form-control @error('video_link') is-invalid @enderror" id="property-video" name="video_link" placeholder="e.g. https://www.youtube.com/watch?v=..." value="{{ old('video_link') }}">
                                                        @error('video_link')
                                                             <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                   </div>
                                              </div>
                                             <div class="col-lg-6">
                                                  <div class="mb-3">
                                                       <label for="property-latitude" class="form-label">Latitude</label>
                                                       <input type="number" step="any" id="property-latitude" name="latitude" class="form-control" placeholder="e.g. 11.5564" value="{{ old('latitude', '11.5564') }}">
                                                  </div>
                                             </div>
                                             <div class="col-lg-6">
                                                  <div class="mb-3">
                                                       <label for="property-longitude" class="form-label">Longitude</label>
                                                       <input type="number" step="any" id="property-longitude" name="longitude" class="form-control" placeholder="e.g. 104.9282" value="{{ old('longitude', '104.9282') }}">
                                                  </div>
                                             </div>
                                             <div class="col-lg-12">
                                                  <label class="form-label">Select Location on Map</label>
                                                  <div id="location-picker-map" style="height: 350px; border-radius: 8px; z-index: 1;"></div>
                                                  <small class="text-muted mt-1 d-block">Click anywhere on the map to set the property's Latitude and Longitude.</small>
                                             </div>
                                        </div>
                                   </div>
                              </div>

                              <div class="mb-3 rounded">
                                   <div class="row justify-content-end g-2">
                                        <div class="col-lg-2">
                                             <button type="submit" class="btn btn-outline-success w-100">Create Property</button>
                                        </div>
                                        <div class="col-lg-2">
                                             <a href="{{route('admin.property.index')}}" class="btn btn-danger w-100">Cancel</a>
                                        </div>
                                   </div>
                              </div>
                              </form>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
(function() {
    var input = document.getElementById('property-images');
    var preview = document.getElementById('image-preview');
    var selectedFiles = [];

    input.addEventListener('change', function() {
        var newFiles = Array.from(this.files);

        if (selectedFiles.length + newFiles.length > 5) {
            alert('Maximum 5 images allowed.');
            this.value = '';
            return;
        }

        newFiles.forEach(function(f) { selectedFiles.push(f); });
        rebuildPreview();
        syncInput();
    });

    function rebuildPreview() {
        preview.innerHTML = '';
        selectedFiles.forEach(function(file, idx) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var div = document.createElement('div');
                div.style.cssText = 'position:relative; width:120px; height:120px; border-radius:8px; overflow:hidden; border:2px solid #e2e8f0; flex-shrink:0;';

                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
                div.appendChild(img);

                // Cover badge on first
                if (idx === 0) {
                    var badge = document.createElement('span');
                    badge.textContent = 'Cover';
                    badge.style.cssText = 'position:absolute;top:4px;left:4px;background:#22c55e;color:#fff;font-size:10px;padding:2px 6px;border-radius:4px;font-weight:700;';
                    div.appendChild(badge);
                }

                // Remove button
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.innerHTML = '&times;';
                btn.style.cssText = 'position:absolute;top:4px;right:4px;width:24px;height:24px;background:#ef4444;color:#fff;border:none;border-radius:50%;font-size:16px;line-height:24px;text-align:center;cursor:pointer;padding:0;';
                btn.setAttribute('data-idx', idx);
                btn.addEventListener('click', function() {
                    selectedFiles.splice(parseInt(this.getAttribute('data-idx')), 1);
                    rebuildPreview();
                    syncInput();
                });
                div.appendChild(btn);

                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    function syncInput() {
        var dt = new DataTransfer();
        selectedFiles.forEach(function(f) { dt.items.add(f); });
        input.files = dt.files;
    }
})();

// Leaflet Map Picker
document.addEventListener("DOMContentLoaded", function() {
    var latInput = document.getElementById('property-latitude');
    var lngInput = document.getElementById('property-longitude');
    
    // Default coords (e.g. Phnom Penh)
    var defaultLat = latInput.value ? parseFloat(latInput.value) : 11.5564;
    var defaultLng = lngInput.value ? parseFloat(lngInput.value) : 104.9282;

    var map = L.map('location-picker-map').setView([defaultLat, defaultLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([defaultLat, defaultLng], {
        draggable: true
    }).addTo(map);

    function updateInputs(lat, lng) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
    }

    // Update inputs on marker drag
    marker.on('dragend', function(e) {
        var pos = marker.getLatLng();
        updateInputs(pos.lat, pos.lng);
    });

    // Move marker and update inputs on map click
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateInputs(e.latlng.lat, e.latlng.lng);
    });
});
</script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection