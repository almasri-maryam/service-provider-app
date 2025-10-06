@extends('layouts.app')

@section('title', 'Weather App')

@section('styles')
<style>
.weather-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 15px;
    color: white;
}

.weather-icon {
    width: 80px;
    height: 80px;
}

.weather-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.temperature {
    font-size: 3rem;
    font-weight: bold;
}

.weather-details {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    padding: 15px;
}

.loading {
    display: none;
    text-align: center;
    margin-top: 20px;
}

.error-message {
    color: #dc3545;
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    border-radius: 5px;
    padding: 10px;
    margin-top: 15px;
}
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card weather-card text-white">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">
                    <i class="bi bi-cloud-sun"></i> Weather App
                </h2>

                <!-- Weather Form -->
                <form id="weatherForm" class="mb-4">
                    <div class="input-group">
                        <input type="text" id="cityInput" class="form-control form-control-lg"
                               placeholder="Enter city name (e.g., Berlin, London, New York, Tokyo)"
                               value="Berlin" required>
                        <button type="submit" class="btn btn-light btn-lg">
                            <i class="bi bi-search"></i> Get Weather
                        </button>
                    </div>
                </form>

                <!-- Loading Spinner -->
                <div id="loading" class="loading">
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Fetching weather data...</p>
                </div>

                <!-- Weather Results -->
                <div id="weatherResult" style="display: none;">
                    <div class="weather-info">
                        <div>
                            <h3 id="cityName" class="mb-0"></h3>
                            <small id="country" class="text-light"></small>
                        </div>
                        <div class="text-end">
                            <div class="temperature" id="temperature"></div>
                            <div id="description" class="text-capitalize"></div>
                        </div>
                    </div>

                    <div class="weather-details">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="mb-2">
                                    <i class="bi bi-droplet-fill fs-4"></i>
                                </div>
                                <div id="humidity"></div>
                                <small>Humidity</small>
                            </div>
                            <div class="col-6">
                                <div class="mb-2">
                                    <i class="bi bi-wind fs-4"></i>
                                </div>
                                <div id="windSpeed"></div>
                                <small>Wind Speed</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Error Message -->
                <div id="errorMessage" class="error-message" style="display: none;"></div>
            </div>
        </div>

        <!-- API Information -->
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle"></i> How it works</h5>
                <p class="card-text">
                    This weather app uses Laravel's HTTP client to fetch data from <strong>Open-Meteo</strong>
                    using the exact API format you provided. It's completely free with no API key required!
                </p>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Features:</h6>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle text-success"></i> No API key required</li>
                            <li><i class="bi bi-check-circle text-success"></i> Completely free</li>
                            <li><i class="bi bi-check-circle text-success"></i> Global weather data</li>
                            <li><i class="bi bi-check-circle text-success"></i> Real-time information</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Technical details:</h6>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-code-slash"></i> Laravel Http facade</li>
                            <li><i class="bi bi-geo-alt"></i> Open-Meteo API</li>
                            <li><i class="bi bi-cloud-sun"></i> Current + hourly forecast</li>
                            <li><i class="bi bi-lightning"></i> AJAX requests</li>
                        </ul>
                        <small class="text-muted mt-2 d-block">
                            API: <code>https://api.open-meteo.com/v1/forecast</code>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('weatherForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const city = document.getElementById('cityInput').value.trim();
    if (!city) return;

    // Show loading
    document.getElementById('loading').style.display = 'block';
    document.getElementById('weatherResult').style.display = 'none';
    document.getElementById('errorMessage').style.display = 'none';

    // Fetch weather data
    fetch(`/weather/api?city=${encodeURIComponent(city)}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('loading').style.display = 'none';

            if (data.success) {
                // Update weather information
                document.getElementById('cityName').textContent = data.data.city;
                document.getElementById('country').textContent = data.data.country;
                document.getElementById('temperature').textContent = `${Math.round(data.data.temperature)}°C`;
                document.getElementById('description').textContent = data.data.description;
                document.getElementById('humidity').textContent = `${data.data.humidity}%`;
                document.getElementById('windSpeed').textContent = `${data.data.wind_speed} m/s`;

                document.getElementById('weatherResult').style.display = 'block';
            } else {
                document.getElementById('errorMessage').textContent = data.message;
                document.getElementById('errorMessage').style.display = 'block';
            }
        })
        .catch(error => {
            document.getElementById('loading').style.display = 'none';
            document.getElementById('errorMessage').textContent = 'Network error. Please try again.';
            document.getElementById('errorMessage').style.display = 'block';
            console.error('Error:', error);
        });
});
</script>
@endsection
