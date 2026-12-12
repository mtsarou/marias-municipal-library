// Library location coordinates
const libraryLatitude = 38.041597667490066;
const libraryLongitude = 23.81664477116464;

// Initialize the interactive map
const libraryMap = L.map("library-map").setView(
    [libraryLatitude, libraryLongitude],
    16
);

// Add OpenStreetMap tile layer
L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(libraryMap);

// Add library location marker
const libraryMarker = L.marker([
    libraryLatitude,
    libraryLongitude
]).addTo(libraryMap);

// Add information popup
libraryMarker.bindPopup(
    "<strong>Maria's Municipal Library</strong><br>" +
    "74 Sorou Street<br>" +
    "Marousi, 151 25, Greece<br>" +
    "<em>Educational prototype</em>"
);