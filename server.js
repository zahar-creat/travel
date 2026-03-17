const http = require("http");
const fs = require("fs/promises");
const path = require("path");

const HOST = "127.0.0.1";
const PORT = Number(process.env.PORT || 3000);
const ROOT_DIR = __dirname;
const PUBLIC_DIR = path.join(ROOT_DIR, "public");

function getDataFile() {
  return process.env.TRAVEL_DIARY_DATA_FILE || path.join(ROOT_DIR, "data", "store.json");
}

const MIME_TYPES = {
  ".css": "text/css; charset=utf-8",
  ".html": "text/html; charset=utf-8",
  ".js": "application/javascript; charset=utf-8",
  ".json": "application/json; charset=utf-8",
  ".png": "image/png",
  ".svg": "image/svg+xml",
  ".jpg": "image/jpeg",
  ".jpeg": "image/jpeg",
  ".webp": "image/webp"
};

async function readStore() {
  const raw = await fs.readFile(getDataFile(), "utf8");
  return JSON.parse(raw);
}

async function writeStore(store) {
  await fs.writeFile(getDataFile(), JSON.stringify(store, null, 2), "utf8");
}

function makeId(prefix) {
  return `${prefix}-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
}

function sendJson(response, statusCode, payload) {
  response.writeHead(statusCode, {
    "Content-Type": "application/json; charset=utf-8"
  });
  response.end(JSON.stringify(payload));
}

function sendText(response, statusCode, payload) {
  response.writeHead(statusCode, {
    "Content-Type": "text/plain; charset=utf-8"
  });
  response.end(payload);
}

async function parseJsonBody(request) {
  return new Promise((resolve, reject) => {
    let body = "";

    request.on("data", (chunk) => {
      body += chunk;

      if (body.length > 1_000_000) {
        reject(new Error("Request body is too large."));
      }
    });

    request.on("end", () => {
      try {
        resolve(body ? JSON.parse(body) : {});
      } catch (error) {
        reject(new Error("Invalid JSON payload."));
      }
    });

    request.on("error", reject);
  });
}

function normalizeString(value) {
  return typeof value === "string" ? value.trim() : "";
}

function normalizeNumber(value) {
  const parsed = Number(value);
  return Number.isFinite(parsed) ? parsed : null;
}

function normalizeList(value) {
  if (Array.isArray(value)) {
    return value
      .map((item) => normalizeString(item))
      .filter(Boolean);
  }

  return normalizeString(value)
    .split(",")
    .map((item) => item.trim())
    .filter(Boolean);
}

function validateUser(payload) {
  const name = normalizeString(payload.name);
  const email = normalizeString(payload.email).toLowerCase();
  const bio = normalizeString(payload.bio);

  if (!name || name.length < 2) {
    return { error: "Имя пользователя должно содержать не менее 2 символов." };
  }

  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return { error: "Укажите корректный e-mail." };
  }

  return {
    value: {
      name,
      email,
      bio
    }
  };
}

function validateTrip(payload) {
  const userId = normalizeString(payload.userId);
  const title = normalizeString(payload.title);
  const country = normalizeString(payload.country);
  const city = normalizeString(payload.city);
  const startDate = normalizeString(payload.startDate);
  const endDate = normalizeString(payload.endDate);
  const notes = normalizeString(payload.notes);
  const imageUrl = normalizeString(payload.imageUrl);
  const address = normalizeString(payload.location?.address || payload.address);
  const lat = normalizeNumber(payload.location?.lat ?? payload.lat);
  const lng = normalizeNumber(payload.location?.lng ?? payload.lng);
  const amount = normalizeNumber(payload.cost?.amount ?? payload.amount);
  const currency = normalizeString(payload.cost?.currency || payload.currency || "RUB").toUpperCase();
  const heritageSites = normalizeList(payload.heritageSites);
  const placesToVisit = normalizeList(payload.placesToVisit);
  const safety = normalizeNumber(payload.ratings?.safety ?? payload.safety);
  const transport = normalizeNumber(payload.ratings?.transport ?? payload.transport);
  const greenery = normalizeNumber(payload.ratings?.greenery ?? payload.greenery);

  if (!userId) {
    return { error: "Выберите пользователя для создания записи." };
  }

  if (!title || !country || !city) {
    return { error: "Заполните название путешествия, страну и город." };
  }

  if (!startDate || !endDate) {
    return { error: "Укажите даты начала и окончания путешествия." };
  }

  if (startDate > endDate) {
    return { error: "Дата начала не может быть позже даты окончания." };
  }

  if (amount === null || amount < 0) {
    return { error: "Стоимость путешествия должна быть неотрицательным числом." };
  }

  if (lat === null || lng === null) {
    return { error: "Укажите координаты местоположения или получите их через геолокацию." };
  }

  if (Math.abs(lat) > 90 || Math.abs(lng) > 180) {
    return { error: "Координаты местоположения выходят за допустимый диапазон." };
  }

  const ratings = { safety, transport, greenery };

  for (const [key, value] of Object.entries(ratings)) {
    if (!Number.isInteger(value) || value < 1 || value > 5) {
      return { error: `Оценка ${key} должна быть целым числом от 1 до 5.` };
    }
  }

  return {
    value: {
      userId,
      title,
      country,
      city,
      startDate,
      endDate,
      notes,
      imageUrl,
      location: {
        lat,
        lng,
        address
      },
      cost: {
        amount,
        currency
      },
      heritageSites,
      placesToVisit,
      ratings
    }
  };
}

function enrichTrips(store, activeUserId) {
  return store.trips
    .filter((trip) => (activeUserId ? trip.userId !== activeUserId : true))
    .map((trip) => ({
      ...trip,
      user: store.users.find((user) => user.id === trip.userId) || null
    }))
    .sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
}

async function handleApi(request, response, url) {
  if (request.method === "GET" && url.pathname === "/api/health") {
    sendJson(response, 200, { status: "ok" });
    return true;
  }

  if (request.method === "GET" && url.pathname === "/api/users") {
    const store = await readStore();
    sendJson(response, 200, store.users);
    return true;
  }

  if (request.method === "POST" && url.pathname === "/api/users") {
    const payload = await parseJsonBody(request);
    const validated = validateUser(payload);

    if (validated.error) {
      sendJson(response, 400, { error: validated.error });
      return true;
    }

    const store = await readStore();

    if (store.users.some((user) => user.email === validated.value.email)) {
      sendJson(response, 409, { error: "Пользователь с таким e-mail уже существует." });
      return true;
    }

    const user = {
      id: makeId("user"),
      ...validated.value,
      createdAt: new Date().toISOString()
    };

    store.users.push(user);
    await writeStore(store);
    sendJson(response, 201, user);
    return true;
  }

  if (request.method === "GET" && url.pathname === "/api/trips") {
    const store = await readStore();
    const excludeUserId = normalizeString(url.searchParams.get("excludeUserId"));
    sendJson(response, 200, enrichTrips(store, excludeUserId));
    return true;
  }

  if (request.method === "POST" && url.pathname === "/api/trips") {
    const payload = await parseJsonBody(request);
    const validated = validateTrip(payload);

    if (validated.error) {
      sendJson(response, 400, { error: validated.error });
      return true;
    }

    const store = await readStore();
    const author = store.users.find((user) => user.id === validated.value.userId);

    if (!author) {
      sendJson(response, 404, { error: "Указанный пользователь не найден." });
      return true;
    }

    const trip = {
      id: makeId("trip"),
      ...validated.value,
      createdAt: new Date().toISOString()
    };

    store.trips.push(trip);
    await writeStore(store);

    sendJson(response, 201, {
      ...trip,
      user: author
    });
    return true;
  }

  return false;
}

async function serveStaticFile(requestPath, response) {
  const safePath = requestPath === "/" ? "/index.html" : requestPath;
  const fullPath = path.normalize(path.join(PUBLIC_DIR, safePath));

  if (!fullPath.startsWith(PUBLIC_DIR)) {
    sendText(response, 403, "Forbidden");
    return;
  }

  try {
    const content = await fs.readFile(fullPath);
    const extension = path.extname(fullPath).toLowerCase();
    const contentType = MIME_TYPES[extension] || "application/octet-stream";

    response.writeHead(200, { "Content-Type": contentType });
    response.end(content);
  } catch (error) {
    if (error.code === "ENOENT") {
      sendText(response, 404, "Not found");
      return;
    }

    throw error;
  }
}

function createServer() {
  return http.createServer(async (request, response) => {
    const url = new URL(request.url, `http://${request.headers.host}`);

    try {
      const handled = await handleApi(request, response, url);

      if (handled) {
        return;
      }

      if (request.method === "GET") {
        await serveStaticFile(url.pathname, response);
        return;
      }

      sendText(response, 405, "Method not allowed");
    } catch (error) {
      sendJson(response, 500, {
        error: "Внутренняя ошибка сервера.",
        details: error.message
      });
    }
  });
}

if (require.main === module) {
  createServer().listen(PORT, HOST, () => {
    console.log(`Travel diary app is running at http://${HOST}:${PORT}`);
  });
}

module.exports = {
  createServer,
  readStore
};
