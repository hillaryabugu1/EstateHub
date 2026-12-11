<x-app-layout>

    <div class="super-form-page">
        <div class="super-form-container">

            <div class="super-form-heading">
                <div>
                    <span>PROPERTY MANAGEMENT</span>
                    <h1>Edit Property</h1>
                    <p>Update property information and listing details.</p>
                </div>

                <a href="{{ route('superadmin.properties.index') }}" class="super-back-btn">
                    ← Back to Properties
                </a>
            </div>

            @if($errors->any())
                <div class="super-alert super-alert-error">
                    Please correct the highlighted errors before saving.
                </div>
            @endif

            <div class="super-form-card">

                <div class="super-form-card-heading">
                    <div class="super-form-heading-icon">⌂</div>
                    <div>
                        <h2>Property Information</h2>
                        <p>Editing: {{ $property->title }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('superadmin.properties.update', $property) }}">
                    @csrf
                    @method('PUT')

                    <div class="super-form-grid">

                        @php
                            $fields = [
                                'title' => 'Property Title',
                                'property_type' => 'Property Type',
                                'listing_type' => 'Listing Type',
                                'price' => 'Price (₦)',
                                'phone_number' => 'Phone Number',
                                'location' => 'Street / Full Location',
                                'city' => 'City',
                                'state' => 'State',
                                'bedrooms' => 'Bedrooms',
                                'bathrooms' => 'Bathrooms',
                                'toilets' => 'Toilets',
                                'land_size' => 'Land Size',
                                'land_size_unit' => 'Land Size Unit',
                            ];
                        @endphp

                        @foreach($fields as $field => $label)
                            <div class="super-field">
                                <label for="{{ $field }}">{{ $label }}</label>

                                <input
                                    type="text"
                                    id="{{ $field }}"
                                    name="{{ $field }}"
                                    value="{{ old($field, $property->$field) }}"
                                    class="@error($field) is-invalid @enderror"
                                >

                                @error($field)
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        @endforeach

                    </div>

                    <div class="super-field super-description-field">
                        <label for="description">Property Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                            required
                            class="@error('description') is-invalid @enderror"
                        >{{ old('description', $property->description) }}</textarea>

                        @error('description')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="super-form-notice">
                        <strong>Important:</strong>
                        Changes made here will update the property's existing information.
                    </div>

                    <div class="super-form-actions">
                        <button type="submit" class="super-submit-btn">
                            Save Property Changes →
                        </button>

                        <a href="{{ route('superadmin.properties.index') }}" class="super-cancel-btn">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>