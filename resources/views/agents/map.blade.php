<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Agents Map</title>
    <style>
      #map { height: 100vh; width: 100%; }
    </style>
</head>
<body>
    <div style="margin: 10px 0;background: #f0f0f0; padding: 5px;"><a href="{{ url()->previous() }}">back</a></div>
    <div id="map"></div>

    <script>
    async function initMap() {
        const center = { lat: 0, lng: 0 };
        const map = new google.maps.Map(document.getElementById('map'), {
            zoom: 2,
            center,
        });

        const bounds = new google.maps.LatLngBounds();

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
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function(m){ return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]); });
    }
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap">
    </script>
</body>
</html>