<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Property
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm border p-6 md:p-8">

                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    Update Property Information
                </h3>

                <p class="text-gray-500 text-sm mb-6">
                    Make changes to your property details below.
                </p>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('properties.update', $property) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Property Title</label>
                            <input type="text" name="title"
                                   value="{{ old('title', $property->title) }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Property Type</label>
                            <select name="property_type" required
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach(['House', 'Apartment', 'Land', 'Commercial Property', 'Office Space', 'Other'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('property_type', $property->property_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Listing Type</label>
                            <select name="listing_type"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select Listing Type</option>
                                @foreach(['For Sale', 'For Rent', 'Short Let'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('listing_type', $property->listing_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Price (₦)</label>
                            <input type="number" name="price" min="0" step="0.01"
                                   value="{{ old('price', $property->price) }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Contact Phone Number</label>
                            <input type="text" name="phone_number"
                                   value="{{ old('phone_number', $property->phone_number) }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Location / Address</label>
                            <input type="text" name="location"
                                   value="{{ old('location', $property->location) }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">City</label>
                            <input type="text" name="city"
                                   value="{{ old('city', $property->city) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">State</label>
                            <input type="text" name="state"
                                   value="{{ old('state', $property->state) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Bedrooms</label>
                            <input type="number" name="bedrooms" min="0"
                                   value="{{ old('bedrooms', $property->bedrooms) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Bathrooms</label>
                            <input type="number" name="bathrooms" min="0"
                                   value="{{ old('bathrooms', $property->bathrooms) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Toilets</label>
                            <input type="number" name="toilets" min="0"
                                   value="{{ old('toilets', $property->toilets) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Land Size</label>
                            <input type="number" name="land_size" min="0"
                                   value="{{ old('land_size', $property->land_size) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Land Size Unit</label>
                            <select name="land_size_unit"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select Unit</option>
                                @foreach(['Plot', 'Acre', 'Hectare', 'Square Metres', 'Square Feet'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('land_size_unit', $property->land_size_unit) == $unit ? 'selected' : '' }}>
                                        {{ $unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Property Description</label>
                            <textarea name="description" rows="6" required
                                      class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $property->description) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Current Thumbnail</label>

                            @if($property->thumbnail)
                                <img src="{{ asset('storage/' . $property->thumbnail) }}"
                                     alt="Current property thumbnail"
                                     class="w-48 h-32 object-cover rounded-lg mb-3">
                            @else
                                <p class="text-sm text-gray-500 mb-3">No thumbnail uploaded.</p>
                            @endif

                            <label class="block text-sm font-semibold mb-2">Upload New Thumbnail (Optional)</label>
                            <input type="file" name="thumbnail" accept="image/*"
                                   class="w-full rounded-lg border border-gray-300 p-2">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">
                                Add More Property Images (Optional)
                            </label>
                            <input type="file" name="images[]" accept="image/*" multiple
                                   class="w-full rounded-lg border border-gray-300 p-2">
                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 mt-8">

                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-7 py-3 rounded-lg font-semibold">
                            Save Changes
                        </button>

                        <a href="{{ route('properties.my-properties') }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-7 py-3 rounded-lg font-semibold text-center">
                            Cancel
                        </a>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>