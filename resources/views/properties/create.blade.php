<x-app-layout>

    <div class="estate-dashboard">
        <div class="estate-dashboard-container">

            {{-- Page Heading --}}
            <div class="my-properties-heading">
                <div>
                    <span class="dashboard-eyebrow">ESTATEHUB PROPERTY PORTAL</span>
                    <h1>Submit a Property</h1>
                    <p>Provide accurate information about the property you want to list.</p>
                </div>

                <a href="{{ route('properties.my-properties') }}" class="create-back-btn">
                    ← My Properties
                </a>
            </div>


            {{-- Information Banner --}}
            <div class="create-property-notice">
                <div class="create-notice-icon">i</div>
                <div>
                    <strong>Before you submit</strong>
                    <p>
                        Your property will be reviewed by an administrator.
                        It will become publicly visible once approved.
                    </p>
                </div>
            </div>


            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="create-property-errors">
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- Property Form --}}
            <div class="create-property-card">

                <div class="create-property-card-header">
                    <span class="dashboard-eyebrow">NEW LISTING</span>
                    <h2>Property Information</h2>
                    <p>Fields marked with * are required.</p>
                </div>


                <form action="{{ route('properties.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf


                    {{-- Basic Information --}}
                    <div class="create-form-section">

                        <div class="create-form-section-title">
                            <span>01</span>
                            <div>
                                <h3>Basic Information</h3>
                                <p>Tell us about the property.</p>
                            </div>
                        </div>

                        <div class="create-form-grid">

                            <div class="create-form-field">
                                <label>Property Title *</label>
                                <input type="text"
                                       name="title"
                                       value="{{ old('title') }}"
                                       placeholder="e.g. Beautiful 3 Bedroom Apartment"
                                       required>
                            </div>

                            <div class="create-form-field">
                                <label>Property Type *</label>
                                <select name="property_type" required>
                                    <option value="">Select Property Type</option>

                                    @foreach(['House','Apartment','Land','Duplex','Commercial Property','Shop','Office','Other'] as $type)
                                        <option value="{{ $type }}"
                                            {{ old('property_type') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="create-form-field">
                                <label>Listing Type</label>
                                <select name="listing_type">
                                    <option value="">Select Listing Type</option>
                                    <option value="For Sale" {{ old('listing_type') == 'For Sale' ? 'selected' : '' }}>For Sale</option>
                                    <option value="For Rent" {{ old('listing_type') == 'For Rent' ? 'selected' : '' }}>For Rent</option>
                                    <option value="Lease" {{ old('listing_type') == 'Lease' ? 'selected' : '' }}>For Lease</option>
                                </select>
                            </div>

                            <div class="create-form-field">
                                <label>Price (₦) *</label>
                                <input type="number"
                                       name="price"
                                       value="{{ old('price') }}"
                                       placeholder="Enter property price"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                        </div>
                    </div>


                    {{-- Location Information --}}
                    <div class="create-form-section">

                        <div class="create-form-section-title">
                            <span>02</span>
                            <div>
                                <h3>Location Details</h3>
                                <p>Where is this property located?</p>
                            </div>
                        </div>

                        <div class="create-form-grid">

                            <div class="create-form-field">
                                <label>Location / Address *</label>
                                <input type="text"
                                       name="location"
                                       value="{{ old('location') }}"
                                       placeholder="Street or area"
                                       required>
                            </div>

                            <div class="create-form-field">
                                <label>City</label>
                                <input type="text"
                                       name="city"
                                       value="{{ old('city') }}"
                                       placeholder="Enter city">
                            </div>

                            <div class="create-form-field">
                                <label>State</label>
                                <input type="text"
                                       name="state"
                                       value="{{ old('state') }}"
                                       placeholder="Enter state">
                            </div>

                            <div class="create-form-field">
                                <label>Contact Phone Number *</label>
                                <input type="text"
                                       name="phone_number"
                                       value="{{ old('phone_number') }}"
                                       placeholder="Enter contact number"
                                       required>
                            </div>

                        </div>
                    </div>


                    {{-- Property Features --}}
                    <div class="create-form-section">

                        <div class="create-form-section-title">
                            <span>03</span>
                            <div>
                                <h3>Property Features</h3>
                                <p>Provide details about the property size and facilities.</p>
                            </div>
                        </div>

                        <div class="create-form-grid">

                            <div class="create-form-field">
                                <label>Bedrooms</label>
                                <input type="number"
                                       name="bedrooms"
                                       value="{{ old('bedrooms') }}"
                                       min="0"
                                       placeholder="Number of bedrooms">
                            </div>

                            <div class="create-form-field">
                                <label>Bathrooms</label>
                                <input type="number"
                                       name="bathrooms"
                                       value="{{ old('bathrooms') }}"
                                       min="0"
                                       placeholder="Number of bathrooms">
                            </div>

                            <div class="create-form-field">
                                <label>Toilets</label>
                                <input type="number"
                                       name="toilets"
                                       value="{{ old('toilets') }}"
                                       min="0"
                                       placeholder="Number of toilets">
                            </div>

                            <div class="create-form-field">
                                <label>Land Size</label>
                                <input type="number"
                                       name="land_size"
                                       value="{{ old('land_size') }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Enter land size">
                            </div>

                            <div class="create-form-field">
                                <label>Land Size Unit</label>
                                <select name="land_size_unit">
                                    <option value="">Select Unit</option>

                                    @foreach(['Square Metres','Plots','Acres','Hectares','Square Feet'] as $unit)
                                        <option value="{{ $unit }}"
                                            {{ old('land_size_unit') == $unit ? 'selected' : '' }}>
                                            {{ $unit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>


                    {{-- Description --}}
                    <div class="create-form-section">

                        <div class="create-form-section-title">
                            <span>04</span>
                            <div>
                                <h3>Property Description</h3>
                                <p>Give buyers or tenants a clear description.</p>
                            </div>
                        </div>

                        <div class="create-form-field">
                            <label>Description *</label>
                            <textarea name="description"
                                      rows="6"
                                      placeholder="Describe the property, its features, condition and surroundings..."
                                      required>{{ old('description') }}</textarea>
                        </div>

                    </div>


                    {{-- Images --}}
                    <div class="create-form-section">

                        <div class="create-form-section-title">
                            <span>05</span>
                            <div>
                                <h3>Property Images</h3>
                                <p>Upload clear images to attract potential buyers and tenants.</p>
                            </div>
                        </div>

                        <div class="create-image-upload-grid">

                            <div class="create-image-upload-box">
                                <div class="create-upload-icon">▧</div>

                                <h4>Main Property Image</h4>

                                <p>Choose the main image for your listing.</p>

                                <input type="file"
                                       name="thumbnail"
                                       accept="image/*">

                                <small>Maximum file size: 5MB.</small>
                            </div>


                            <div class="create-image-upload-box">
                                <div class="create-upload-icon">▤</div>

                                <h4>Additional Images</h4>

                                <p>You can select multiple property images.</p>

                                <input type="file"
                                       name="images[]"
                                       accept="image/*"
                                       multiple>

                                <small>Maximum 5MB per image.</small>
                            </div>

                        </div>

                    </div>


                    {{-- Submit Buttons --}}
                    <div class="create-form-footer">

                        <a href="{{ route('properties.my-properties') }}"
                           class="create-cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" class="create-submit-btn">
                            Submit Property →
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>