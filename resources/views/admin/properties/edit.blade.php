<x-app-layout>

    <div class="admin-edit-page">
        <div class="admin-edit-container">

            <div class="admin-edit-heading">
                <div>
                    <span>PROPERTY MANAGEMENT</span>
                    <h1>Edit Property</h1>
                    <p>Update and manage the submitted property information.</p>
                </div>

                <a href="{{ route('admin.properties.index') }}" class="admin-edit-back">
                    ← Back to Properties
                </a>
            </div>

            <div class="admin-edit-card">

                <div class="admin-edit-card-header">
                    <div>
                        <span>EDIT LISTING</span>
                        <h2>Property Information</h2>
                        <p>Make the necessary changes to this property listing.</p>
                    </div>

                    <div class="admin-edit-icon">⌂</div>
                </div>

                @if($errors->any())
                    <div class="admin-edit-errors">
                        <strong>Please correct the following errors:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.properties.update', $property->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="admin-edit-section">
                        <h3>Basic Information</h3>
                        <p>Enter the main details of the property.</p>

                        <div class="admin-edit-grid">

                            <div class="admin-edit-field full">
                                <label>Property Title *</label>
                                <input type="text"
                                       name="title"
                                       value="{{ old('title', $property->title) }}"
                                       required>
                            </div>

                            <div class="admin-edit-field">
                                <label>Property Type *</label>
                                <input type="text"
                                       name="property_type"
                                       value="{{ old('property_type', $property->property_type) }}"
                                       required>
                            </div>

                            <div class="admin-edit-field">
                                <label>Listing Type</label>
                                <input type="text"
                                       name="listing_type"
                                       value="{{ old('listing_type', $property->listing_type) }}">
                            </div>

                            <div class="admin-edit-field">
                                <label>Price (₦) *</label>
                                <input type="number"
                                       name="price"
                                       value="{{ old('price', $property->price) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            <div class="admin-edit-field">
                                <label>Phone Number *</label>
                                <input type="text"
                                       name="phone_number"
                                       value="{{ old('phone_number', $property->phone_number) }}"
                                       required>
                            </div>

                            <div class="admin-edit-field full">
                                <label>Property Description *</label>
                                <textarea name="description"
                                          rows="6"
                                          required>{{ old('description', $property->description) }}</textarea>
                            </div>

                        </div>
                    </div>

                    <div class="admin-edit-section">
                        <h3>Location Information</h3>
                        <p>Update where this property is situated.</p>

                        <div class="admin-edit-grid">

                            <div class="admin-edit-field full">
                                <label>Full Location *</label>
                                <input type="text"
                                       name="location"
                                       value="{{ old('location', $property->location) }}"
                                       required>
                            </div>

                            <div class="admin-edit-field">
                                <label>City</label>
                                <input type="text"
                                       name="city"
                                       value="{{ old('city', $property->city) }}">
                            </div>

                            <div class="admin-edit-field">
                                <label>State</label>
                                <input type="text"
                                       name="state"
                                       value="{{ old('state', $property->state) }}">
                            </div>

                        </div>
                    </div>

                    <div class="admin-edit-section">
                        <h3>Property Features</h3>
                        <p>Update the property's available facilities and measurements.</p>

                        <div class="admin-edit-grid">

                            <div class="admin-edit-field">
                                <label>Bedrooms</label>
                                <input type="number"
                                       name="bedrooms"
                                       value="{{ old('bedrooms', $property->bedrooms) }}"
                                       min="0">
                            </div>

                            <div class="admin-edit-field">
                                <label>Bathrooms</label>
                                <input type="number"
                                       name="bathrooms"
                                       value="{{ old('bathrooms', $property->bathrooms) }}"
                                       min="0">
                            </div>

                            <div class="admin-edit-field">
                                <label>Toilets</label>
                                <input type="number"
                                       name="toilets"
                                       value="{{ old('toilets', $property->toilets) }}"
                                       min="0">
                            </div>

                            <div class="admin-edit-field">
                                <label>Land Size</label>
                                <input type="number"
                                       name="land_size"
                                       value="{{ old('land_size', $property->land_size) }}"
                                       min="0"
                                       step="0.01">
                            </div>

                            <div class="admin-edit-field">
                                <label>Land Size Unit</label>
                                <input type="text"
                                       name="land_size_unit"
                                       value="{{ old('land_size_unit', $property->land_size_unit) }}"
                                       placeholder="e.g. plots, acres, sqm">
                            </div>

                        </div>
                    </div>

                    <div class="admin-edit-actions">

                        <button type="submit" class="admin-edit-save">
                            Save Changes
                        </button>

                        <a href="{{ route('admin.properties.index') }}"
                           class="admin-edit-cancel">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>