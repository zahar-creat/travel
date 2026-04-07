document.addEventListener('DOMContentLoaded', () => {
    const geoButton = document.querySelector('#geo-button');
    const latitudeInput = document.querySelector('#latitude');
    const longitudeInput = document.querySelector('#longitude');
    const locationInput = document.querySelector('#location_name');

    if (!geoButton || !latitudeInput || !longitudeInput) {
        return;
    }

    geoButton.addEventListener('click', () => {
        if (!navigator.geolocation) {
            window.alert('Браузер не поддерживает геолокацию.');
            return;
        }

        geoButton.disabled = true;
        geoButton.textContent = 'Определяем...';

        navigator.geolocation.getCurrentPosition(
            (position) => {
                latitudeInput.value = position.coords.latitude.toFixed(6);
                longitudeInput.value = position.coords.longitude.toFixed(6);

                if (locationInput && locationInput.value.trim() === '') {
                    locationInput.value = 'Текущая геопозиция';
                }

                geoButton.disabled = false;
                geoButton.textContent = 'Определить геопозицию';
            },
            () => {
                window.alert('Не удалось получить геопозицию. Введите координаты вручную.');
                geoButton.disabled = false;
                geoButton.textContent = 'Определить геопозицию';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
            }
        );
    });
});
