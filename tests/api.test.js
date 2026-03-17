const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("fs/promises");
const os = require("os");
const path = require("path");

test("API creates a user and returns trips excluding active author", async () => {
  const tempDir = await fs.mkdtemp(path.join(os.tmpdir(), "travel-diary-"));
  const tempStore = path.join(tempDir, "store.json");
  const sourceStore = path.join(__dirname, "..", "data", "store.json");

  await fs.copyFile(sourceStore, tempStore);
  process.env.TRAVEL_DIARY_DATA_FILE = tempStore;

  const { createServer, readStore } = require("../server");
  const baseline = await readStore();
  const server = createServer();

  await new Promise((resolve) => server.listen(0, "127.0.0.1", resolve));

  const address = server.address();
  const baseUrl = `http://127.0.0.1:${address.port}`;

  try {
    const userResponse = await fetch(`${baseUrl}/api/users`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        name: "Тестовый пользователь",
        email: `test-${Date.now()}@example.com`,
        bio: "Проверка API"
      })
    });

    assert.equal(userResponse.status, 201);
    const createdUser = await userResponse.json();
    assert.equal(createdUser.name, "Тестовый пользователь");

    const tripResponse = await fetch(`${baseUrl}/api/trips?excludeUserId=${createdUser.id}`);
    assert.equal(tripResponse.status, 200);
    const trips = await tripResponse.json();

    assert.ok(Array.isArray(trips));
    assert.equal(trips.some((trip) => trip.userId === createdUser.id), false);
    assert.ok(trips.length >= baseline.trips.length);
  } finally {
    await new Promise((resolve) => server.close(resolve));
    delete process.env.TRAVEL_DIARY_DATA_FILE;
    await fs.rm(tempDir, { recursive: true, force: true });
  }
});
