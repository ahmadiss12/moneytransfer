<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Agents Map</title>
    <style>
      #map { height: 100vh; width: 100%; }
      /* locate button */
      #locate-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 10;
        background: #fff;
        border: 1px solid #ddd;
        padding: 8px 10px;
        border-radius: 6px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.2);
        cursor: pointer;
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      }
    </style>
</head>
<body>
    <div id="map"></div>
    <button id="locate-btn">Locate me</button>

    <script>
    let map, userMarker, accuracyCircle, bounds;

    async function initMap() {
        const center = { lat: 0, lng: 0 };
        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 2,
            center,
        });

        bounds = new google.maps.LatLngBounds();

        // fetch agents and place markers
        const res = await fetch('/agents/geo');
        const agents = await res.json();

        agents.forEach(a => {
            if (a.latitude == null || a.longitude == null) return;
            const pos = { lat: parseFloat(a.latitude), lng: parseFloat(a.longitude) };
            const marker = new google.maps.Marker({
                position: pos,
                map,
                title: a.store_name || 'Agent',
            });
            bounds.extend(pos);

            const infowindow = new google.maps.InfoWindow({
                content: `<div><strong>${escapeHtml(a.store_name || '')}</strong><br>${escapeHtml(a.address || '')}</div>`
            });

            marker.addListener('click', () => infowindow.open(map, marker));
        });

        if (!bounds.isEmpty()) {
            map.fitBounds(bounds);
        }

        // wire locate button
        document.getElementById('locate-btn').addEventListener('click', locateUser);
    }

    function locateUser() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser.');
            return;
        }

        navigator.geolocation.getCurrentPosition(pos => {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            const accuracy = pos.coords.accuracy || 0;
            const userPos = { lat, lng };

            // remove previous
            if (userMarker) userMarker.setMap(null);
            if (accuracyCircle) accuracyCircle.setMap(null);

            userMarker = new google.maps.Marker({
                position: userPos,
                map,
                title: 'Your location',
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: '#007bff',
                    fillOpacity: 1,
                    strokeColor: '#fff',
                    strokeWeight: 2
                }
            });

            accuracyCircle = new google.maps.Circle({
                strokeOpacity: 0.2,
                strokeWeight: 1,
                fillColor: '#cce5ff',
                fillOpacity: 0.35,
                map,
                center: userPos,
                radius: accuracy
            });

            // center and zoom appropriate
            map.panTo(userPos);
            map.setZoom(14);

            // extend bounds so markers remain visible if needed
            try {
                bounds.extend(userPos);
                // don't overwrite fitBounds if you already adjusted map
            } catch (e) {}
        }, err => {
            if (err.code === 1) {
                alert('Location access denied. Allow location permissions and try again.');
            } else {
                alert('Could not determine location: ' + err.message);
            }
        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
    }

    // simple escaping
    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function(m){ return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]); });
    }
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap">
    </script>
</body>
</html>