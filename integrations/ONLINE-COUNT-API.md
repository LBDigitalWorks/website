# Online Player Count API

This API allows the game server to update the online player count displayed on the website homepage.

## Overview

The online player count is stored in the `server_status` table and displayed on the homepage in the hero section. The game server should update this count periodically (e.g., every 30 seconds).

## Database Schema

**Table:** `server_status`

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| online_count | integer | Current number of online players |
| last_updated | timestamp | When the count was last updated |
| created_at | timestamp | Record creation time |
| updated_at | timestamp | Record update time |

## API Endpoints

### 1. Update Online Count (POST)

Updates the current online player count.

**Endpoint:** `POST /api/game/status/online`

**Authentication:** Requires `X-API-Key` header

**Request Body:**
```json
{
  "count": 42
}
```

**Request Example:**
```bash
curl -X POST https://elvarg.io/api/game/status/online \
  -H "Content-Type: application/json" \
  -H "X-API-Key: your-secret-api-key" \
  -d '{"count": 42}'
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Online count updated successfully",
  "online_count": 42,
  "timestamp": "2025-10-28T16:30:00.000000Z"
}
```

**Error Response (500):**
```json
{
  "success": false,
  "error": "Failed to update online count",
  "message": "Database error details..."
}
```

---

### 2. Get Online Count (GET)

Retrieves the current online player count.

**Endpoint:** `GET /api/game/status/online`

**Authentication:** Requires `X-API-Key` header

**Request Example:**
```bash
curl https://elvarg.io/api/game/status/online \
  -H "X-API-Key: your-secret-api-key"
```

**Success Response (200):**
```json
{
  "success": true,
  "online_count": 42,
  "last_updated": "2025-10-28T16:30:00.000000Z"
}
```

**Error Response (500):**
```json
{
  "success": false,
  "error": "Failed to fetch online count",
  "message": "Error details..."
}
```

---

## Java Integration Example

### Using OkHttp (Recommended)

```java
import okhttp3.*;
import com.google.gson.JsonObject;
import java.io.IOException;

public class OnlineCountUpdater {
    private static final String API_URL = "https://elvarg.io/api/game/status/online";
    private static final String API_KEY = "your-secret-api-key";
    private static final MediaType JSON = MediaType.get("application/json; charset=utf-8");

    private final OkHttpClient client = new OkHttpClient();

    /**
     * Update the online player count on the website
     */
    public void updateOnlineCount(int count) {
        JsonObject json = new JsonObject();
        json.addProperty("count", count);

        RequestBody body = RequestBody.create(json.toString(), JSON);

        Request request = new Request.Builder()
            .url(API_URL)
            .addHeader("X-API-Key", API_KEY)
            .post(body)
            .build();

        try (Response response = client.newCall(request).execute()) {
            if (response.isSuccessful()) {
                System.out.println("Online count updated: " + count);
            } else {
                System.err.println("Failed to update online count: " + response.code());
            }
        } catch (IOException e) {
            System.err.println("Network error updating online count: " + e.getMessage());
        }
    }

    /**
     * Get the current online count from the website
     */
    public int getOnlineCount() {
        Request request = new Request.Builder()
            .url(API_URL)
            .addHeader("X-API-Key", API_KEY)
            .get()
            .build();

        try (Response response = client.newCall(request).execute()) {
            if (response.isSuccessful() && response.body() != null) {
                String responseBody = response.body().string();
                // Parse JSON and extract online_count
                // Using Gson:
                JsonObject json = new Gson().fromJson(responseBody, JsonObject.class);
                return json.get("online_count").getAsInt();
            }
        } catch (IOException e) {
            System.err.println("Network error fetching online count: " + e.getMessage());
        }
        return 0;
    }
}
```

### Periodic Update Task

```java
import java.util.concurrent.Executors;
import java.util.concurrent.ScheduledExecutorService;
import java.util.concurrent.TimeUnit;

public class ServerStatusTask {
    private final OnlineCountUpdater updater = new OnlineCountUpdater();
    private final ScheduledExecutorService scheduler = Executors.newScheduledThreadPool(1);

    /**
     * Start periodic updates every 30 seconds
     */
    public void start() {
        scheduler.scheduleAtFixedRate(() -> {
            int onlineCount = getOnlinePlayers(); // Your method to count online players
            updater.updateOnlineCount(onlineCount);
        }, 0, 30, TimeUnit.SECONDS);
    }

    /**
     * Stop periodic updates
     */
    public void stop() {
        scheduler.shutdown();
    }

    /**
     * Get the number of online players from your game server
     */
    private int getOnlinePlayers() {
        // Replace with your actual player count logic
        return World.getPlayers().size();
    }
}
```

---

## Integration Steps

### 1. Set Up API Key

The API key is configured in your `.env` file:

```env
GAME_API_KEY=your-secret-api-key-here
```

**Generate a secure API key:**
```bash
php artisan tinker
>>> Str::random(64)
```

Copy the generated key to your `.env` file.

### 2. Add Dependencies (Java)

Add OkHttp to your `pom.xml`:

```xml
<dependency>
    <groupId>com.squareup.okhttp3</groupId>
    <artifactId>okhttp</artifactId>
    <version>4.12.0</version>
</dependency>
<dependency>
    <groupId>com.google.code.gson</groupId>
    <artifactId>gson</artifactId>
    <version>2.10.1</version>
</dependency>
```

### 3. Initialize the Task

In your game server startup:

```java
public class GameServer {
    private ServerStatusTask statusTask;

    public void start() {
        // ... other startup code

        // Start online count updates
        statusTask = new ServerStatusTask();
        statusTask.start();

        System.out.println("Online count updater started");
    }

    public void stop() {
        // Stop online count updates
        if (statusTask != null) {
            statusTask.stop();
        }

        // ... other shutdown code
    }
}
```

### 4. Test the Integration

**Manual test from command line:**

```bash
# Update count
curl -X POST http://localhost:8000/api/game/status/online \
  -H "Content-Type: application/json" \
  -H "X-API-Key: your-secret-api-key" \
  -d '{"count": 5}'

# Get count
curl http://localhost:8000/api/game/status/online \
  -H "X-API-Key: your-secret-api-key"
```

**Check the homepage:**

Visit `http://localhost:8000/` and verify the "Online" stat updates correctly.

---

## How It Works

1. **Game Server** counts online players (e.g., `World.getPlayers().size()`)
2. **Scheduled Task** runs every 30 seconds
3. **POST request** sent to `/api/game/status/online` with current count
4. **Laravel** validates request and updates `server_status` table
5. **Homepage** displays the count from database on page load

---

## Best Practices

### Update Frequency
- **Recommended:** Every 30-60 seconds
- **Not recommended:** Every 1-5 seconds (too frequent, unnecessary load)

### Error Handling
- Log failed updates but don't crash the game server
- Use exponential backoff for retries
- Don't block game thread - run updates asynchronously

### Security
- Never expose the API key in client-side code
- Rotate API key periodically
- Use HTTPS in production

### Monitoring
- Log successful updates at INFO level
- Log failures at ERROR level
- Track update success rate

---

## Troubleshooting

### Problem: Count not updating on homepage

**Solution 1:** Check if update request is successful
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log
```

**Solution 2:** Verify database has record
```bash
php artisan tinker
>>> App\Models\ServerStatus::first()
```

**Solution 3:** Clear Laravel cache
```bash
php artisan cache:clear
php artisan config:clear
```

### Problem: 403 Forbidden Error

**Cause:** Invalid or missing API key

**Solution:** Verify API key matches `.env` file:
```bash
# In .env file
GAME_API_KEY=your-api-key-here
```

### Problem: 500 Internal Server Error

**Cause:** Database error or migration not run

**Solution:** Run migrations
```bash
php artisan migrate
```

---

## Related Documentation

- [Game Server Integration Summary](GAME-SERVER-INTEGRATION-SUMMARY.md) - Overview of all game server APIs
- [Vote System API](GAME-SERVER-API.md) - Vote rewards integration
- [Donation System API](GAME-SERVER-API.md) - Store purchases integration
- [Highscore API](HIGHSCORE-INTEGRATION.md) - Player stats integration

---

## API Status Codes

| Code | Meaning | Description |
|------|---------|-------------|
| 200 | OK | Request successful |
| 400 | Bad Request | Invalid request body (e.g., missing `count` field) |
| 401 | Unauthorized | Missing or invalid `X-API-Key` header |
| 500 | Internal Server Error | Server error (check logs) |

---

## Complete Example Project Structure

```
game-server/
├── src/
│   └── com/
│       └── elvarg/
│           └── api/
│               ├── OnlineCountUpdater.java
│               ├── ServerStatusTask.java
│               └── ApiConfig.java
├── config/
│   └── api.properties
│       └── api.key=your-secret-key
│       └── api.url=https://elvarg.io/api
└── pom.xml
```

---

**Note:** The online count is cached on page load. To see real-time updates, refresh the homepage after the game server updates the count.
