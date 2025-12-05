<template>
    <div class="relative">
        <svg
            viewBox="0 0 960 600"
            class="w-full h-auto"
            xmlns="http://www.w3.org/2000/svg"
        >
            <g>
                <!-- States -->
                <path
                    v-for="state in states"
                    :key="state.code"
                    :d="state.path"
                    :class="[
                        'cursor-pointer transition-all duration-150',
                        selectedState === state.code
                            ? 'fill-indigo-600 stroke-indigo-700'
                            : 'fill-gray-300 hover:fill-indigo-400 stroke-white'
                    ]"
                    stroke-width="1"
                    @click="selectState(state.code)"
                    @mouseenter="hoveredState = state"
                    @mouseleave="hoveredState = null"
                >
                    <title>{{ state.name }}</title>
                </path>
            </g>
        </svg>

        <!-- Tooltip -->
        <div
            v-if="hoveredState"
            class="absolute top-2 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white px-3 py-2 rounded-lg text-sm font-medium shadow-lg pointer-events-none z-10"
        >
            {{ hoveredState.name }}
        </div>

        <!-- Legend -->
        <div class="mt-4 flex items-center justify-center gap-4 text-sm">
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-gray-300 rounded"></div>
                <span class="text-gray-600">Available</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-indigo-600 rounded"></div>
                <span class="text-gray-600">Selected</span>
            </div>
        </div>

        <!-- Selected State Info -->
        <div v-if="selectedState" class="mt-4 text-center">
            <p class="text-sm text-gray-600">
                Showing candidates for
                <span class="font-semibold text-gray-900">{{ getStateName(selectedState) }}</span>
            </p>
            <button
                @click="clearSelection"
                class="mt-2 text-sm text-indigo-600 hover:text-indigo-500 font-medium"
            >
                Clear Selection
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    selectedState: String,
    availableStates: Array,
});

const emit = defineEmits(['stateSelected']);

const hoveredState = ref(null);

// Simplified US map with state paths (using basic shapes for demonstration)
// In production, you'd want more accurate SVG paths from a library
const states = computed(() => {
    // This is a simplified representation - you can replace with actual SVG paths
    return [
        { code: 'AL', name: 'Alabama', path: 'M730,400 L750,400 L750,450 L730,450 Z' },
        { code: 'AK', name: 'Alaska', path: 'M100,500 L200,500 L200,550 L100,550 Z' },
        { code: 'AZ', name: 'Arizona', path: 'M200,350 L250,350 L250,450 L200,450 Z' },
        { code: 'AR', name: 'Arkansas', path: 'M600,380 L650,380 L650,420 L600,420 Z' },
        { code: 'CA', name: 'California', path: 'M100,200 L150,200 L150,400 L100,400 Z' },
        { code: 'CO', name: 'Colorado', path: 'M350,280 L420,280 L420,340 L350,340 Z' },
        { code: 'CT', name: 'Connecticut', path: 'M850,220 L870,220 L870,240 L850,240 Z' },
        { code: 'DE', name: 'Delaware', path: 'M820,280 L835,280 L835,300 L820,300 Z' },
        { code: 'FL', name: 'Florida', path: 'M760,450 L800,450 L800,530 L760,530 Z' },
        { code: 'GA', name: 'Georgia', path: 'M740,380 L780,380 L780,450 L740,450 Z' },
        { code: 'HI', name: 'Hawaii', path: 'M250,520 L320,520 L320,560 L250,560 Z' },
        { code: 'ID', name: 'Idaho', path: 'M220,120 L270,120 L270,220 L220,220 Z' },
        { code: 'IL', name: 'Illinois', path: 'M630,260 L670,260 L670,350 L630,350 Z' },
        { code: 'IN', name: 'Indiana', path: 'M680,270 L710,270 L710,340 L680,340 Z' },
        { code: 'IA', name: 'Iowa', path: 'M570,240 L620,240 L620,290 L570,290 Z' },
        { code: 'KS', name: 'Kansas', path: 'M480,310 L560,310 L560,360 L480,360 Z' },
        { code: 'KY', name: 'Kentucky', path: 'M680,320 L750,320 L750,360 L680,360 Z' },
        { code: 'LA', name: 'Louisiana', path: 'M600,430 L660,430 L660,480 L600,480 Z' },
        { code: 'ME', name: 'Maine', path: 'M870,100 L900,100 L900,180 L870,180 Z' },
        { code: 'MD', name: 'Maryland', path: 'M800,290 L830,290 L830,310 L800,310 Z' },
        { code: 'MA', name: 'Massachusetts', path: 'M850,200 L890,200 L890,220 L850,220 Z' },
        { code: 'MI', name: 'Michigan', path: 'M680,200 L730,200 L730,280 L680,280 Z' },
        { code: 'MN', name: 'Minnesota', path: 'M550,150 L610,150 L610,240 L550,240 Z' },
        { code: 'MS', name: 'Mississippi', path: 'M650,380 L680,380 L680,460 L650,460 Z' },
        { code: 'MO', name: 'Missouri', path: 'M580,300 L640,300 L640,370 L580,370 Z' },
        { code: 'MT', name: 'Montana', path: 'M280,120 L400,120 L400,200 L280,200 Z' },
        { code: 'NE', name: 'Nebraska', path: 'M450,260 L550,260 L550,310 L450,310 Z' },
        { code: 'NV', name: 'Nevada', path: 'M160,200 L220,200 L220,340 L160,340 Z' },
        { code: 'NH', name: 'New Hampshire', path: 'M860,160 L880,160 L880,200 L860,200 Z' },
        { code: 'NJ', name: 'New Jersey', path: 'M830,260 L850,260 L850,295 L830,295 Z' },
        { code: 'NM', name: 'New Mexico', path: 'M320,360 L380,360 L380,450 L320,450 Z' },
        { code: 'NY', name: 'New York', path: 'M800,200 L860,200 L860,260 L800,260 Z' },
        { code: 'NC', name: 'North Carolina', path: 'M760,340 L840,340 L840,380 L760,380 Z' },
        { code: 'ND', name: 'North Dakota', path: 'M450,150 L540,150 L540,200 L450,200 Z' },
        { code: 'OH', name: 'Ohio', path: 'M720,260 L770,260 L770,320 L720,320 Z' },
        { code: 'OK', name: 'Oklahoma', path: 'M480,360 L580,360 L580,410 L480,410 Z' },
        { code: 'OR', name: 'Oregon', path: 'M120,140 L210,140 L210,210 L120,210 Z' },
        { code: 'PA', name: 'Pennsylvania', path: 'M770,250 L830,250 L830,295 L770,295 Z' },
        { code: 'RI', name: 'Rhode Island', path: 'M870,215 L885,215 L885,230 L870,230 Z' },
        { code: 'SC', name: 'South Carolina', path: 'M760,370 L800,370 L800,410 L760,410 Z' },
        { code: 'SD', name: 'South Dakota', path: 'M450,210 L540,210 L540,260 L450,260 Z' },
        { code: 'TN', name: 'Tennessee', path: 'M680,350 L770,350 L770,390 L680,390 Z' },
        { code: 'TX', name: 'Texas', path: 'M420,380 L550,380 L550,500 L420,500 Z' },
        { code: 'UT', name: 'Utah', path: 'M260,240 L320,240 L320,350 L260,350 Z' },
        { code: 'VT', name: 'Vermont', path: 'M850,170 L870,170 L870,200 L850,200 Z' },
        { code: 'VA', name: 'Virginia', path: 'M760,310 L830,310 L830,350 L760,350 Z' },
        { code: 'WA', name: 'Washington', path: 'M150,80 L230,80 L230,150 L150,150 Z' },
        { code: 'WV', name: 'West Virginia', path: 'M750,290 L790,290 L790,330 L750,330 Z' },
        { code: 'WI', name: 'Wisconsin', path: 'M620,180 L670,180 L670,260 L620,260 Z' },
        { code: 'WY', name: 'Wyoming', path: 'M320,200 L400,200 L400,270 L320,270 Z' },
        { code: 'DC', name: 'District of Columbia', path: 'M815,295 L825,295 L825,305 L815,305 Z' },
    ];
});

function selectState(stateCode) {
    if (props.selectedState === stateCode) {
        emit('stateSelected', null);
    } else {
        emit('stateSelected', stateCode);
    }
}

function clearSelection() {
    emit('stateSelected', null);
}

function getStateName(code) {
    return states.value.find(s => s.code === code)?.name || code;
}
</script>
