// Initialiser la map avec les coordonnées de Cahors
const map = L.map('map').setView([44.4518, 1.4422], 13);

// Ajouter le fond de carte OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    maxZoom: 19
}).addTo(map);

// Définir les points d'intérêt
const pointsOfInterest = [
    {
        name: 'Gare SNCF Cahors',
        description: 'Accès & Transport - Liaisons vers Toulouse, Brive et Paris',
        coords: [44.4464, 1.4419],
        icon: 'train'
    },
    {
        name: 'Office de Tourisme',
        description: 'Place François Mitterrand - Ouvert 7j/7 - Tel: 05 65 53 20 65',
        coords: [44.4505, 1.4438],
        icon: 'info'
    },
    {
        name: 'Hôpital de Cahors',
        description: 'Santé & Urgences - Urgences: 112 • Pompiers: 18 • Police: 17',
        coords: [44.4542, 1.4300],
        icon: 'hospital'
    },
    {
        name: 'Centre-ville Cahors',
        description: 'Hébergements - Hôtels, Chambres d\'hôtes, Campings',
        coords: [44.4490, 1.4420],
        icon: 'bed'
    },
    {
        name: 'Services Utiles',
        description: 'Banques, Postes, Commerces - Au centre-ville',
        coords: [44.4510, 1.4400],
        icon: 'shopping'
    }
];

// Créer les icônes personnalisées
const iconConfig = {
    train: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    }),
    info: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    }),
    hospital: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    }),
    bed: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    }),
    shopping: L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-grey.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    })
};

// Ajouter les marqueurs à la map
pointsOfInterest.forEach(point => {
    const marker = L.marker(point.coords, { icon: iconConfig[point.icon] })
        .addTo(map)
        .bindPopup(`
            <div style="font-weight: bold; color: #8b2635;">${point.name}</div>
            <div style="margin-top: 5px; font-size: 12px;">${point.description}</div>
        `);
});

// Ajouter les monuments touristiques importants
const monuments = [
    {
        name: 'Pont Valentré',
        coords: [44.4456, 1.4312],
        type: 'Monument UNESCO'
    },
    {
        name: 'Cathédrale Saint-Étienne',
        coords: [44.4507, 1.4458],
        type: 'Monument UNESCO'
    }
];

// Ajouter les monuments avec une icône différente
monuments.forEach(monument => {
    const monumentIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-violet.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });
    
    L.marker(monument.coords, { icon: monumentIcon })
        .addTo(map)
        .bindPopup(`
            <div style="font-weight: bold; color: #2e5339;">${monument.name}</div>
            <div style="margin-top: 5px; font-size: 12px;">${monument.type}</div>
        `);
});
