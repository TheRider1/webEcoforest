@extends('layout')

@section('content')

<h1 class="mb-3">Minijuego: Invernadero Ecoforest 🎮</h1>
<p class="text-muted">
    Cuida tus plantitas virtuales. Riega, usa fertilizante y gana <strong>monedas Ecoforest</strong> para comprar
    más plantas. Es solo un juego de demostración, no afecta la base de datos real.
</p>

<style>
    .greenhouse-header {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        border-radius: 16px;
        padding: 15px 20px;
    }

    body.dark-mode .greenhouse-header {
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
    }

    .plant-card {
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }

    .plant-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #e8f5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-right: 12px;
        border: 2px solid #2e7d32;
    }

    body.dark-mode .plant-avatar {
        background: #1b5e20;
        border-color: #a5d6a7;
    }

    .plant-header {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }

    .badge-level {
        background-color: #c8e6c9;
        color: #2e7d32;
    }

    body.dark-mode .badge-level {
        background-color: #1b5e20;
        color: #c8e6c9;
    }
</style>

<div class="greenhouse-header mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-1">Tus recursos</h4>
        <small class="text-muted">Riega plantas hasta el 100% para ganar monedas. Con 10 monedas compras otra plantita.</small>
    </div>
    <div>
        <span class="badge bg-success me-2" id="ecoCoins">Monedas: 0</span>
        <span class="badge bg-info text-dark" id="plantCount">Plantas: 1</span>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3" id="greenhouse">
            {{-- Aquí se generan las plantitas con JS --}}
        </div>

        <hr>

        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-success btn-sm" id="btnAddPlant" disabled>
                Comprar nueva planta (10 monedas)
            </button>
            <small class="text-muted">
                Cada planta que completas al 100% sube de nivel y te da <strong>5 monedas</strong>.
            </small>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Estado del juego (solo en el navegador)
    let coins  = 0;
    let plants = [];

    const greenhouse   = document.getElementById('greenhouse');
    const ecoCoinsEl   = document.getElementById('ecoCoins');
    const plantCountEl = document.getElementById('plantCount');
    const btnAddPlant  = document.getElementById('btnAddPlant');

    const plantTypes = [
        { name: 'Girasol',   emoji: '🌻' },
        { name: 'Pino',      emoji: '🌲' },
        { name: 'Tomate',    emoji: '🍅' },
        { name: 'Cactus',    emoji: '🌵' },
        { name: 'Lechuga',   emoji: '🥬' },
        { name: 'Flor azul', emoji: '🌼' }
    ];

    function randomPlantType() {
        return plantTypes[Math.floor(Math.random() * plantTypes.length)];
    }

    function createPlant(customName = null) {
        const t = randomPlantType();
        return {
            id: Date.now() + Math.random(),
            name: customName || t.name,
            emoji: t.emoji,
            hydration: 0, // 0 a 100
            level: 1
        };
    }

    function renderPlants() {
        greenhouse.innerHTML = '';

        plants.forEach(plant => {
            const col = document.createElement('div');
            col.className = 'col-md-4 col-sm-6';

            const card = document.createElement('div');
            card.className = 'card plant-card h-100 border border-success';

            const body = document.createElement('div');
            body.className = 'card-body';

            // Header con avatar + nombre
            const header = document.createElement('div');
            header.className = 'plant-header';

            const avatar = document.createElement('div');
            avatar.className = 'plant-avatar';
            avatar.textContent = plant.emoji;

            const titleWrap = document.createElement('div');

            const title = document.createElement('h5');
            title.className = 'card-title mb-1';
            title.textContent = plant.name;

            const level = document.createElement('span');
            level.className = 'badge badge-level';
            level.textContent = 'Nivel ' + plant.level;

            titleWrap.appendChild(title);
            titleWrap.appendChild(level);

            header.appendChild(avatar);
            header.appendChild(titleWrap);

            // texto de hidratación
            const subtitle = document.createElement('p');
            subtitle.className = 'text-muted mb-2';
            subtitle.textContent = 'Hidratación ' + plant.hydration + '%';

            // barra de progreso
            const progress = document.createElement('div');
            progress.className = 'progress mb-2';
            const bar = document.createElement('div');
            bar.className = 'progress-bar bg-success';
            bar.style.width = plant.hydration + '%';
            bar.setAttribute('aria-valuemin', '0');
            bar.setAttribute('aria-valuemax', '100');
            bar.setAttribute('aria-valuenow', plant.hydration);
            progress.appendChild(bar);

            const btnWater = document.createElement('button');
            btnWater.className = 'btn btn-sm btn-success me-2';
            btnWater.textContent = 'Regar (+20%)';
            btnWater.addEventListener('click', function () {
                waterPlant(plant.id);
            });

            const btnFertilize = document.createElement('button');
            btnFertilize.className = 'btn btn-sm btn-outline-success';
            btnFertilize.textContent = 'Fertilizante (+5%)';
            btnFertilize.addEventListener('click', function () {
                fertilizePlant(plant.id);
            });

            body.appendChild(header);
            body.appendChild(subtitle);
            body.appendChild(progress);
            body.appendChild(btnWater);
            body.appendChild(btnFertilize);

            card.appendChild(body);
            col.appendChild(card);
            greenhouse.appendChild(col);
        });

        plantCountEl.textContent = 'Plantas: ' + plants.length;
    }

    function updateCoins() {
        ecoCoinsEl.textContent = 'Monedas: ' + coins;
        btnAddPlant.disabled = coins < 10;
    }

    function waterPlant(id) {
        const plant = plants.find(p => p.id === id);
        if (!plant) return;

        plant.hydration = Math.min(plant.hydration + 20, 100);
        checkReward(plant);
        renderPlants();
    }

    function fertilizePlant(id) {
        const plant = plants.find(p => p.id === id);
        if (!plant) return;

        plant.hydration = Math.min(plant.hydration + 5, 100);
        checkReward(plant);
        renderPlants();
    }

    function checkReward(plant) {
        if (plant.hydration === 100) {
            plant.level += 1;
            coins += 5;
            plant.hydration = 0;

            alert('¡Bien hecho! ' + plant.name + ' ha crecido. Ganas 5 monedas Ecoforest.');
            updateCoins();
        }
    }

    btnAddPlant.addEventListener('click', function () {
        if (coins < 10) return;
        coins -= 10;

        const newName = 'Planta ' + (plants.length + 1);
        plants.push(createPlant(newName));

        updateCoins();
        renderPlants();
    });

    // Inicializar con una plantita
    plants.push(createPlant('Plántula inicial'));
    renderPlants();
    updateCoins();
});
</script>

@endsection
