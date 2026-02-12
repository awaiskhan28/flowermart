@push('script')
  <script src="https://maps.googleapis.com/maps/api/js?key={{config('services.google.map_key')}}&libraries=places"></script>

  <script>
let map, marker, geocoder;

function initAutocomplete() {
    const input = document.getElementById('location-input');
    const autocomplete = new google.maps.places.Autocomplete(input);
    geocoder = new google.maps.Geocoder();

    const fallbackPosition = { lat: 25.276987, lng: 55.296249 }; // Dubai fallback

    // Get saved coordinates from hidden inputs (as floats)
    const latInput = parseFloat(document.getElementById('latitude').value);
    const lngInput = parseFloat(document.getElementById('longitude').value);

    let initialPosition;

    if (!isNaN(latInput) && !isNaN(lngInput)) {
        initialPosition = { lat: latInput, lng: lngInput };
    } else {
        initialPosition = fallbackPosition;
    }

    // Initialize map and marker
    map = new google.maps.Map(document.getElementById("map"), {
        center: initialPosition,
        zoom: 13,
    });

    marker = new google.maps.Marker({
        position: initialPosition,
        map: map,
        draggable: true,
    });

    // Do NOT call reverseGeocode here on load,
    // so existing address input value stays intact.

    // Marker drag event: update inputs and reverse geocode address
    marker.addListener('dragend', function (e) {
        const lat = e.latLng.lat();
        const lng = e.latLng.lng();
        updateLocation(lat, lng);
        reverseGeocode(lat, lng);
    });

    // Autocomplete place selection: update location & inputs
    autocomplete.addListener("place_changed", function () {
        const place = autocomplete.getPlace();

        if (!place.geometry || !place.geometry.location) {
            alert("No details available for input: '" + place.name + "'");
            return;
        }

        const lat = place.geometry.location.lat();
        const lng = place.geometry.location.lng();
        updateLocation(lat, lng);
    });

    // Map click event: update location & reverse geocode
    map.addListener("click", function (e) {
        const lat = e.latLng.lat();
        const lng = e.latLng.lng();
        updateLocation(lat, lng);
        reverseGeocode(lat, lng);
    });

    // Optional: If no saved coordinates, try to get browser location
    if (isNaN(latInput) || isNaN(lngInput)) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    updateLocation(userLocation.lat, userLocation.lng);
                    reverseGeocode(userLocation.lat, userLocation.lng);
                },
                function () {
                    // Geolocation denied or failed - do nothing, stay at fallback
                }
            );
        }
    }
}

// Updates marker position, map center, and hidden inputs
function updateLocation(lat, lng) {
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    map.setCenter({ lat, lng });
    map.setZoom(15);
    marker.setPosition({ lat, lng });
}

// Reverse geocode lat/lng to address and update input field
function reverseGeocode(lat, lng) {
    const latlng = { lat: lat, lng: lng };
    geocoder.geocode({ location: latlng }, (results, status) => {
        if (status === "OK" && results[0]) {
            document.getElementById("location-input").value = results[0].formatted_address;
        }
    });
}

google.maps.event.addDomListener(window, "load", initAutocomplete);

        $(document).ready(function() {
            $('#country_id').change(function() {
                let countryId = $(this).val();
                if (countryId) {
                    $.ajax({
                        url: "{{ url('get-states') }}/" + countryId,
                        type: 'GET',
                        success: function(response) {
                            let stateSelect = $('#state_id');
                            stateSelect.empty().append(
                            '<option value="">Select State</option>');

                            $.each(response.states, function(i, state) {
                                stateSelect.append('<option value="' + state.id + '">' +
                                    state.name + '</option>');
                            });

                            $('#area_id').empty().append(
                                '<option value="">Select Area</option>');
                        }
                    });
                } else {
                    $('#state_id').empty().append('<option value="">Select State</option>');
                    $('#area_id').empty().append('<option value="">Select Area</option>');
                }
            });

            $('.address-select-btn').click(function() {
                let id = $(this).data('id');
                $('#address_id').val(id);
            })

            $('#state_id').change(function() {
                let stateId = $(this).val();
                if (stateId) {
                    $.ajax({
                        url: "{{ url('get-areas') }}/" + stateId,
                        type: 'GET',
                        success: function(areas) {
                            let areaSelect = $('#area_id');
                            areaSelect.empty().append('<option value="">Select Area</option>');
                            $.each(areas, function(i, area) {
                                areaSelect.append('<option value="' + area.id + '">' +
                                    area.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#area').empty().append('<option value="">Select Area</option>');
                }
            });
        });
    </script>
@endpush
