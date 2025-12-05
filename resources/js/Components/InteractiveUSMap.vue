<template>
    <div>
        <div class="relative">
            <div id="map" class="h-96 rounded-lg border border-gray-300"></div>

            <!-- Loading Overlay -->
            <div v-if="loadingCounties" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 rounded-lg">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 animate-spin text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="mt-2 text-sm font-medium text-gray-900">Loading county boundaries...</p>
                </div>
            </div>
        </div>

        <!-- Selected State Info -->
        <div v-if="selectedState" class="mt-4 rounded-lg bg-indigo-50 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-indigo-900">{{ selectedStateName }}</h3>
                    <p class="text-sm text-indigo-700">Click a county to view local candidates</p>
                </div>
                <div class="flex gap-2">
                    <button
                        @click="zoomToState(selectedState)"
                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500"
                    >
                        Re-center Map
                    </button>
                    <button
                        @click="clearSelection"
                        class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-indigo-600 ring-1 ring-inset ring-indigo-600 hover:bg-indigo-50"
                    >
                        Clear Selection
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const props = defineProps({
    selectedState: String,
});

const emit = defineEmits(['stateSelected', 'countySelected']);

const map = ref(null);
const stateLayer = ref(null);
const countyLayer = ref(null);
const selectedStateName = ref('');
const selectedCounty = ref(null);
const loadingCounties = ref(false);

// US State boundaries GeoJSON
const statesGeoJSON = {
    type: 'FeatureCollection',
    features: [
        // Simplified state boundaries - in production you'd load from a file
        // For now we'll use a simpler approach with state centers and boundaries
    ]
};

// State centers for initial view
const stateCenters = {
    'AL': [32.806671, -86.791130], 'AK': [61.370716, -152.404419], 'AZ': [33.729759, -111.431221],
    'AR': [34.969704, -92.373123], 'CA': [36.116203, -119.681564], 'CO': [39.059811, -105.311104],
    'CT': [41.597782, -72.755371], 'DE': [39.318523, -75.507141], 'DC': [38.897438, -77.026817],
    'FL': [27.766279, -81.686783], 'GA': [33.040619, -83.643074], 'HI': [21.094318, -157.498337],
    'ID': [44.240459, -114.478828], 'IL': [40.349457, -88.986137], 'IN': [39.849426, -86.258278],
    'IA': [42.011539, -93.210526], 'KS': [38.526600, -96.726486], 'KY': [37.668140, -84.670067],
    'LA': [31.169546, -91.867805], 'ME': [44.693947, -69.381927], 'MD': [39.063946, -76.802101],
    'MA': [42.230171, -71.530106], 'MI': [43.326618, -84.536095], 'MN': [45.694454, -93.900192],
    'MS': [32.741646, -89.678696], 'MO': [38.456085, -92.288368], 'MT': [46.921925, -110.454353],
    'NE': [41.125370, -98.268082], 'NV': [38.313515, -117.055374], 'NH': [43.452492, -71.563896],
    'NJ': [40.298904, -74.521011], 'NM': [34.840515, -106.248482], 'NY': [42.165726, -74.948051],
    'NC': [35.630066, -79.806419], 'ND': [47.528912, -99.784012], 'OH': [40.388783, -82.764915],
    'OK': [35.565342, -96.928917], 'OR': [44.572021, -122.070938], 'PA': [40.590752, -77.209755],
    'RI': [41.680893, -71.511780], 'SC': [33.856892, -80.945007], 'SD': [44.299782, -99.438828],
    'TN': [35.747845, -86.692345], 'TX': [31.054487, -97.563461], 'UT': [40.150032, -111.862434],
    'VT': [44.045876, -72.710686], 'VA': [37.769337, -78.169968], 'WA': [47.400902, -121.490494],
    'WV': [38.491226, -80.954453], 'WI': [44.268543, -89.616508], 'WY': [42.755966, -107.302490],
};

onMounted(() => {
    initializeMap();
    loadStatesBoundaries();
});

watch(() => props.selectedState, (newState) => {
    if (newState && stateCenters[newState]) {
        zoomToState(newState);
        selectedStateName.value = getStateName(newState);
    } else if (!newState) {
        selectedStateName.value = '';
        resetMapView();
    }
});

function initializeMap() {
    // Initialize map centered on US
    map.value = L.map('map').setView([39.8283, -98.5795], 4);

    // Add tile layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
    }).addTo(map.value);
}

function loadStatesBoundaries() {
    // Create interactive markers for each state
    Object.entries(stateCenters).forEach(([code, coords]) => {
        const stateName = getStateName(code);

        // Create a circle marker for each state
        const marker = L.circle(coords, {
            color: props.selectedState === code ? '#4F46E5' : '#9CA3AF',
            fillColor: props.selectedState === code ? '#6366F1' : '#E5E7EB',
            fillOpacity: 0.5,
            radius: 50000,
            weight: 2,
        }).addTo(map.value);

        marker.bindPopup(`<strong>${stateName}</strong><br>Click to view candidates`);

        marker.on('click', () => {
            handleStateClick(code);
        });

        // Store reference for later updates
        if (!stateLayer.value) {
            stateLayer.value = {};
        }
        stateLayer.value[code] = marker;
    });
}

function handleStateClick(stateCode) {
    emit('stateSelected', stateCode);
    selectedStateName.value = getStateName(stateCode);
    zoomToState(stateCode);

    // Update marker styles
    Object.entries(stateLayer.value || {}).forEach(([code, marker]) => {
        marker.setStyle({
            color: code === stateCode ? '#4F46E5' : '#9CA3AF',
            fillColor: code === stateCode ? '#6366F1' : '#E5E7EB',
        });
    });
}

function zoomToState(stateCode) {
    if (stateCenters[stateCode]) {
        map.value.setView(stateCenters[stateCode], 7);
        // Load counties for this state
        loadCountiesForState(stateCode);
    }
}

async function loadCountiesForState(stateCode) {
    // Remove existing county layer
    if (countyLayer.value) {
        map.value.removeLayer(countyLayer.value);
        countyLayer.value = null;
    }

    loadingCounties.value = true;

    try {
        // Fetch county GeoJSON from our API
        const response = await fetch(`/api/counties/${stateCode}/geojson`);

        if (!response.ok) {
            throw new Error('Failed to load county data');
        }

        const geoJSON = await response.json();

        // Add county boundaries to map
        countyLayer.value = L.geoJSON(geoJSON, {
            style: {
                color: '#6B7280',
                weight: 1,
                fillColor: '#F3F4F6',
                fillOpacity: 0.5,
            },
            onEachFeature: (feature, layer) => {
                const countyName = feature.properties.NAME || feature.properties.name || 'Unknown';
                const countyFips = feature.id || feature.properties.GEOID;

                // Add popup
                layer.bindPopup(`<strong>${countyName}</strong><br>Click to view local candidates`);

                // Add click handler
                layer.on('click', () => {
                    handleCountyClick(stateCode, countyFips, countyName);
                });

                // Add hover effect
                layer.on('mouseover', function() {
                    this.setStyle({
                        fillColor: '#E0E7FF',
                        fillOpacity: 0.7,
                    });
                });

                layer.on('mouseout', function() {
                    if (selectedCounty.value !== countyFips) {
                        this.setStyle({
                            fillColor: '#F3F4F6',
                            fillOpacity: 0.5,
                        });
                    }
                });
            }
        }).addTo(map.value);

        // Zoom to county layer bounds
        if (countyLayer.value.getBounds().isValid()) {
            map.value.fitBounds(countyLayer.value.getBounds(), { padding: [20, 20] });
        }

    } catch (error) {
        console.error('Error loading counties:', error);

        // Show error message
        const coords = stateCenters[stateCode];
        if (coords) {
            L.popup()
                .setLatLng(coords)
                .setContent(`<div class="text-center text-red-600"><strong>Unable to load county boundaries</strong><br>Showing state-level view</div>`)
                .openOn(map.value);
        }
    } finally {
        loadingCounties.value = false;
    }
}

function handleCountyClick(stateCode, countyFips, countyName) {
    selectedCounty.value = countyFips;

    // Highlight selected county
    countyLayer.value.eachLayer((layer) => {
        const layerFips = layer.feature.id || layer.feature.properties.GEOID;
        if (layerFips === countyFips) {
            layer.setStyle({
                fillColor: '#818CF8',
                fillOpacity: 0.7,
            });
        } else {
            layer.setStyle({
                fillColor: '#F3F4F6',
                fillOpacity: 0.5,
            });
        }
    });

    emit('countySelected', {
        state: stateCode,
        county: countyFips,
        countyName: countyName,
    });
}

function resetMapView() {
    map.value.setView([39.8283, -98.5795], 4);

    // Reset all marker styles
    Object.values(stateLayer.value || {}).forEach(marker => {
        marker.setStyle({
            color: '#9CA3AF',
            fillColor: '#E5E7EB',
        });
    });

    // Remove county layer
    if (countyLayer.value) {
        map.value.removeLayer(countyLayer.value);
        countyLayer.value = null;
    }
}

function clearSelection() {
    emit('stateSelected', null);
    selectedStateName.value = '';
    resetMapView();
}

function getStateName(code) {
    const stateNames = {
        'AL': 'Alabama', 'AK': 'Alaska', 'AZ': 'Arizona', 'AR': 'Arkansas', 'CA': 'California',
        'CO': 'Colorado', 'CT': 'Connecticut', 'DE': 'Delaware', 'DC': 'District of Columbia',
        'FL': 'Florida', 'GA': 'Georgia', 'HI': 'Hawaii', 'ID': 'Idaho', 'IL': 'Illinois',
        'IN': 'Indiana', 'IA': 'Iowa', 'KS': 'Kansas', 'KY': 'Kentucky', 'LA': 'Louisiana',
        'ME': 'Maine', 'MD': 'Maryland', 'MA': 'Massachusetts', 'MI': 'Michigan', 'MN': 'Minnesota',
        'MS': 'Mississippi', 'MO': 'Missouri', 'MT': 'Montana', 'NE': 'Nebraska', 'NV': 'Nevada',
        'NH': 'New Hampshire', 'NJ': 'New Jersey', 'NM': 'New Mexico', 'NY': 'New York',
        'NC': 'North Carolina', 'ND': 'North Dakota', 'OH': 'Ohio', 'OK': 'Oklahoma', 'OR': 'Oregon',
        'PA': 'Pennsylvania', 'RI': 'Rhode Island', 'SC': 'South Carolina', 'SD': 'South Dakota',
        'TN': 'Tennessee', 'TX': 'Texas', 'UT': 'Utah', 'VT': 'Vermont', 'VA': 'Virginia',
        'WA': 'Washington', 'WV': 'West Virginia', 'WI': 'Wisconsin', 'WY': 'Wyoming',
    };
    return stateNames[code] || code;
}
</script>

<style>
/* Ensure Leaflet controls are visible */
#map {
    z-index: 0;
}
</style>
