document.addEventListener("DOMContentLoaded", function() {
    var map = L.map('map', {
        center: [-27.21194,-49.64135], // Centro aproximado do Brasil
        zoom: 12, // Zoom para mostrar o Brasil inteiro
        maxBounds: [[-33.768377, -73.982817], [5.271602, -32.400285]], // Limites aproximados do Brasil
        maxBoundsViscosity: 1.0, // Impede que o mapa seja arrastado para fora dos limites
        worldCopyJump: false // Desabilita a cópia do mapa
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    var marcadoAtual = null;

        // Capturar o clique no mapa
    map.on('click', function (e) {
        // Obtém as coordenadas do ponto clicado
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;

        // Preenche os campos de latitude e longitude com as coordenadas clicadas
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Se já existir um marcador, removê-lo
        if (marcadoAtual) {
            map.removeLayer(marcadoAtual);
        }

        // Adicionar um novo marcador no ponto clicado
        marcadoAtual = L.marker([lat, lng]).addTo(map)
            .bindPopup("Localização selecionada: <br> Latitude: " + lat + "<br> Longitude: " + lng)
            .openPopup();
    });

    // Função para adicionar pontos de coleta no mapa
    function addMarker(lat, lng, popupText, foto, id) {
        var marker = L.marker([lat, lng]).addTo(map);
        
        var imgSrc = foto ? urlImagemBase + "/" + foto : urlImagemDefault;

        // Cria o conteúdo HTML para o popup com a foto e o botão
        var popupContent = `
            <div class='text-center'>    
                <img src="${imgSrc}" alt="Foto do ponto de coleta" style="width: 100px;">
                <a href="/pontoColeta/${id}">
                    <p>${popupText}</p>
                </a>
            </div>
        `;

        // Vincula o popup ao marcador com o conteúdo personalizado
        marker.bindPopup(popupContent);
    }

    // Requisição para buscar os pontos de coleta do banco de dados
    async function fetchPontosDeColeta() {
        try {
            const response = await fetch("http://127.0.0.1:8000/pontosColetas"); // Troque pela URL da sua API
            const pontosDeColeta = await response.json();

            // Itera pelos pontos de coleta e os adiciona no mapa
            pontosDeColeta.forEach(ponto => {
                addMarker(ponto.latitude, ponto.longitude, ponto.nome, ponto.foto, ponto.id);
            });
        } catch (error) {
            console.log("Erro ao carregar pontos de coleta:", error);
        }
    }

    // Chama a função para carregar os pontos de coleta do banco de dados
    fetchPontosDeColeta();

    var popup = L.popup();  

    function onMapClick(e) {
        popup
            .setLatLng(e.latlng)
            .setContent(e.latlng.toString())
            .openOn(map);
    }

    map.on('click', onMapClick);

    loadGeoJSON();

    async function loadGeoJSON() {
        try {
            const request = await fetch("https://servicodados.ibge.gov.br/api/v3/malhas/municipios/4214805?formato=application/vnd.geo+json");
            const response = await request.json();
            L.geoJSON(response).addTo(map);
        } catch (error) {
            console.log(error);
        }
    }
});