const state = {
  users: [],
  trips: [],
  activeUserId: localStorage.getItem("travel-diary-user-id") || ""
};

const userForm = document.getElementById("user-form");
const userSelect = document.getElementById("user-select");
const activeUserCard = document.getElementById("active-user-card");
const tripForm = document.getElementById("trip-form");
const tripFeed = document.getElementById("trip-feed");
const userCount = document.getElementById("user-count");
const tripCount = document.getElementById("trip-count");
const toast = document.getElementById("toast");
const geoButton = document.getElementById("geo-button");

async function request(url, options = {}) {
  const response = await fetch(url, {
    headers: {
      "Content-Type": "application/json"
    },
    ...options
  });

  const payload = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(payload.error || "Не удалось выполнить запрос.");
  }

  return payload;
}

function showToast(message, isError = false) {
  toast.hidden = false;
  toast.textContent = message;
  toast.style.background = isError ? "rgba(143, 39, 39, 0.95)" : "rgba(31, 36, 48, 0.92)";

  clearTimeout(showToast.timer);
  showToast.timer = setTimeout(() => {
    toast.hidden = true;
  }, 3200);
}

function formatMoney(cost) {
  return new Intl.NumberFormat("ru-RU", {
    style: "currency",
    currency: cost.currency || "RUB",
    maximumFractionDigits: 2
  }).format(cost.amount || 0);
}

function renderUsers() {
  userSelect.innerHTML = "";

  if (!state.users.length) {
    userSelect.innerHTML = '<option value="">Нет пользователей</option>';
    activeUserCard.innerHTML = "<p>Сначала создайте пользователя.</p>";
    return;
  }

  if (!state.users.some((user) => user.id === state.activeUserId)) {
    state.activeUserId = state.users[0].id;
  }

  for (const user of state.users) {
    const option = document.createElement("option");
    option.value = user.id;
    option.textContent = `${user.name} (${user.email})`;
    option.selected = user.id === state.activeUserId;
    userSelect.append(option);
  }

  userSelect.value = state.activeUserId;
  localStorage.setItem("travel-diary-user-id", state.activeUserId);

  const activeUser = state.users.find((user) => user.id === state.activeUserId);
  activeUserCard.innerHTML = activeUser
    ? `
      <strong>${activeUser.name}</strong>
      <p>${activeUser.email}</p>
      <p>${activeUser.bio || "Без дополнительного описания."}</p>
    `
    : "<p>Пользователь не выбран.</p>";
}

function renderTrips() {
  userCount.textContent = String(state.users.length);
  tripCount.textContent = String(state.trips.length);

  if (!state.trips.length) {
    tripFeed.innerHTML = '<div class="empty-state">Пока нет путешествий для показа.</div>';
    return;
  }

  tripFeed.innerHTML = state.trips
    .map(
      (trip) => `
        <article class="trip-card">
          <img src="${trip.imageUrl || "https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80"}" alt="${trip.title}" />
          <div class="trip-card__body">
            <p class="eyebrow">${trip.user?.name || "Неизвестный автор"}</p>
            <h3>${trip.title}</h3>
            <p class="trip-card__meta">${trip.country}, ${trip.city} • ${trip.startDate} - ${trip.endDate}</p>
            <p class="trip-card__notes">${trip.notes || "Описание не добавлено."}</p>
            <div class="trip-card__tags">
              <span class="badge">${formatMoney(trip.cost)}</span>
              <span class="badge">Lat: ${Number(trip.location.lat).toFixed(4)}</span>
              <span class="badge">Lng: ${Number(trip.location.lng).toFixed(4)}</span>
            </div>
            <p><strong>Точка:</strong> ${trip.location.address || "Адрес не указан"}</p>
            <p><strong>Оценки:</strong> безопасность ${trip.ratings.safety}/5, транспорт ${trip.ratings.transport}/5, озелененность ${trip.ratings.greenery}/5</p>
            <p><strong>Культурное наследие:</strong> ${trip.heritageSites.length ? trip.heritageSites.join(", ") : "не указано"}</p>
            <p><strong>Места для посещения:</strong> ${trip.placesToVisit.length ? trip.placesToVisit.join(", ") : "не указано"}</p>
          </div>
        </article>
      `
    )
    .join("");
}

async function loadUsers() {
  state.users = await request("/api/users");
  renderUsers();
}

async function loadTrips() {
  const query = state.activeUserId ? `?excludeUserId=${encodeURIComponent(state.activeUserId)}` : "";
  state.trips = await request(`/api/trips${query}`);
  renderTrips();
}

userForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  const formData = new FormData(userForm);
  const payload = Object.fromEntries(formData.entries());

  try {
    const createdUser = await request("/api/users", {
      method: "POST",
      body: JSON.stringify(payload)
    });

    userForm.reset();
    state.activeUserId = createdUser.id;
    await loadUsers();
    await loadTrips();
    showToast("Пользователь создан.");
  } catch (error) {
    showToast(error.message, true);
  }
});

userSelect.addEventListener("change", async (event) => {
  state.activeUserId = event.target.value;
  renderUsers();
  await loadTrips();
});

tripForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  if (!state.activeUserId) {
    showToast("Сначала выберите пользователя.", true);
    return;
  }

  const formData = new FormData(tripForm);
  const payload = {
    userId: state.activeUserId,
    title: formData.get("title"),
    country: formData.get("country"),
    city: formData.get("city"),
    startDate: formData.get("startDate"),
    endDate: formData.get("endDate"),
    notes: formData.get("notes"),
    imageUrl: formData.get("imageUrl"),
    address: formData.get("address"),
    lat: formData.get("lat"),
    lng: formData.get("lng"),
    amount: formData.get("amount"),
    currency: formData.get("currency"),
    heritageSites: formData.get("heritageSites"),
    placesToVisit: formData.get("placesToVisit"),
    safety: formData.get("safety"),
    transport: formData.get("transport"),
    greenery: formData.get("greenery")
  };

  try {
    await request("/api/trips", {
      method: "POST",
      body: JSON.stringify(payload)
    });

    tripForm.reset();
    tripForm.elements.currency.value = "RUB";
    tripForm.elements.amount.value = "0";
    tripForm.elements.safety.value = "4";
    tripForm.elements.transport.value = "4";
    tripForm.elements.greenery.value = "4";
    await loadTrips();
    showToast("Путешествие сохранено.");
  } catch (error) {
    showToast(error.message, true);
  }
});

geoButton.addEventListener("click", () => {
  if (!navigator.geolocation) {
    showToast("Геолокация не поддерживается браузером.", true);
    return;
  }

  navigator.geolocation.getCurrentPosition(
    (position) => {
      tripForm.elements.lat.value = position.coords.latitude.toFixed(6);
      tripForm.elements.lng.value = position.coords.longitude.toFixed(6);
      showToast("Координаты заполнены.");
    },
    () => showToast("Не удалось получить координаты.", true),
    {
      enableHighAccuracy: true,
      timeout: 10000
    }
  );
});

async function init() {
  try {
    await loadUsers();
    await loadTrips();
  } catch (error) {
    showToast(error.message, true);
  }
}

init();
