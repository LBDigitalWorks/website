# Elvarg Game Server API Documentation

**Version**: 1.0.0
**Base URL**: `https://elvarg.io/api/game`
**Authentication**: X-API-Key header

---

## Table of Contents

1. [Authentication](#authentication)
2. [Vote System](#vote-system)
3. [Donation System](#donation-system)
4. [Character Verification](#character-verification)
5. [Player Data](#player-data)
6. [Error Handling](#error-handling)
7. [Java Integration Examples](#java-integration-examples)

---

## Authentication

All API endpoints (except `/health`) require an API key passed in the `X-API-Key` header.

### Setup

Add to your `.env` file:
```env
GAME_SERVER_API_KEY=your-secure-random-api-key-here
```

Generate a secure key:
```bash
php artisan tinker
>>> Str::random(64)
```

### Request Headers

**All requests must include:**
```
X-API-Key: your-api-key-here
Accept: application/json
Content-Type: application/json
```

**Important**: The `Accept: application/json` header is required for all requests. Without it, Laravel will return HTML redirects instead of JSON responses.

### Error Responses

**401 Unauthorized** - Missing API key
```json
{
  "success": false,
  "error": "API key required",
  "message": "Please provide X-API-Key header"
}
```

**403 Forbidden** - Invalid API key
```json
{
  "success": false,
  "error": "Invalid API key",
  "message": "The provided API key is not valid"
}
```

---

## Vote System

### Get Pending Votes

Retrieves all unclaimed votes for a player.

**Endpoint**: `GET /api/game/votes/pending/{username}`

**Parameters**:
- `username` (path) - Player's in-game name

**Example Request**:
```http
GET /api/game/votes/pending/Zezima
X-API-Key: your-api-key-here
```

**Success Response** (200):
```json
{
  "success": true,
  "player": "Zezima",
  "total_votes": 3,
  "votes": [
    {
      "id": 45,
      "vote_site": "RuneLocus",
      "voted_on": "2025-10-27T10:30:00.000000Z",
      "reward_amount": 1
    },
    {
      "id": 46,
      "vote_site": "RSPS-List",
      "voted_on": "2025-10-27T12:15:00.000000Z",
      "reward_amount": 1
    },
    {
      "id": 47,
      "vote_site": "TopG",
      "voted_on": "2025-10-27T14:00:00.000000Z",
      "reward_amount": 1
    }
  ]
}
```

---

### Claim Votes

Marks votes as claimed and returns reward information.

**Endpoint**: `POST /api/game/votes/claim`

**Request Body**:
```json
{
  "username": "Zezima",
  "vote_ids": [45, 46, 47]
}
```

**Validation**:
- `username`: required, string
- `vote_ids`: required, array of integers, must exist in votes table

**Success Response** (200):
```json
{
  "success": true,
  "message": "Claimed 3 votes",
  "player": "Zezima",
  "votes_claimed": 3,
  "total_reward": 3,
  "claimed_vote_ids": [45, 46, 47]
}
```

**Error Response** (422):
```json
{
  "success": false,
  "message": "The vote_ids.0 field must be an integer.",
  "errors": {
    "vote_ids.0": ["The vote_ids.0 field must be an integer."]
  }
}
```

---

## Donation System

### Get Pending Donations

Retrieves all completed but undelivered orders for a player.

**Endpoint**: `GET /api/game/donations/pending/{username}`

**Parameters**:
- `username` (path) - Player's in-game name

**Example Request**:
```http
GET /api/game/donations/pending/Zezima
X-API-Key: your-api-key-here
```

**Success Response** (200):
```json
{
  "success": true,
  "player": "Zezima",
  "total_orders": 2,
  "orders": [
    {
      "order_id": 15,
      "items": [
        {
          "id": 1,
          "name": "Dragon Claws",
          "qty": 1,
          "price": 4999
        },
        {
          "id": 5,
          "name": "Vote Ticket x10",
          "qty": 1,
          "price": 999
        }
      ],
      "total_cents": 5998,
      "created_at": "2025-10-27T10:00:00.000000Z"
    },
    {
      "order_id": 16,
      "items": [
        {
          "id": 3,
          "name": "Platinum Mystery Box",
          "qty": 3,
          "price": 1999
        }
      ],
      "total_cents": 5997,
      "created_at": "2025-10-27T11:30:00.000000Z"
    }
  ]
}
```

---

### Deliver Donations

Marks donation items as delivered to the player.

**Endpoint**: `POST /api/game/donations/deliver`

**Request Body**:
```json
{
  "username": "Zezima",
  "order_ids": [15, 16]
}
```

**Validation**:
- `username`: required, string
- `order_ids`: required, array of integers, must exist in orders table

**Success Response** (200):
```json
{
  "success": true,
  "message": "Delivered 2 orders",
  "player": "Zezima",
  "orders_delivered": 2,
  "delivered_order_ids": [15, 16]
}
```

**Error Response** (422):
```json
{
  "success": false,
  "message": "The order_ids.0 field is required.",
  "errors": {
    "order_ids.0": ["The order_ids.0 field is required."]
  }
}
```

---

## Character Verification

### Generate Verification Code

Generates a 6-digit verification code for character linking.

**Endpoint**: `POST /api/game/character/generate-code`

**Request Body**:
```json
{
  "user_id": 42,
  "ign": "Zezima"
}
```

**Validation**:
- `user_id`: required, integer, must exist in users table
- `ign`: required, string, max 12 characters

**Success Response** (200):
```json
{
  "success": true,
  "message": "Verification code generated",
  "verification_code": "123456",
  "ign": "Zezima",
  "expires_in_minutes": 10
}
```

**Note**: The verification code expires after 10 minutes.

---

### Verify Character

Verifies character ownership using the verification code.

**Endpoint**: `POST /api/game/character/verify`

**Request Body**:
```json
{
  "ign": "Zezima",
  "code": "123456"
}
```

**Validation**:
- `ign`: required, string
- `code`: required, string, exactly 6 digits

**Success Response** (200):
```json
{
  "success": true,
  "message": "Character verified successfully",
  "ign": "Zezima",
  "user_id": 42,
  "is_primary": true
}
```

**Error Response** (404):
```json
{
  "success": false,
  "error": "Invalid verification code or character already verified"
}
```

**Error Response** (400):
```json
{
  "success": false,
  "error": "Verification code expired"
}
```

---

## Player Data

### Get Player Data

Retrieves comprehensive player information.

**Endpoint**: `GET /api/game/player/{username}`

**Parameters**:
- `username` (path) - Player's in-game name

**Example Request**:
```http
GET /api/game/player/Zezima
X-API-Key: your-api-key-here
```

**Success Response** (200) - Linked Character:
```json
{
  "success": true,
  "linked": true,
  "player": {
    "ign": "Zezima",
    "user_id": 42,
    "email": "zezima@example.com",
    "is_primary": true,
    "linked_at": "2025-10-25T14:30:00.000000Z"
  },
  "statistics": {
    "total_votes": 127,
    "pending_votes": 3,
    "total_purchases": 15,
    "pending_deliveries": 2
  }
}
```

**Success Response** (200) - Unlinked Character:
```json
{
  "success": false,
  "linked": false,
  "message": "Character not linked to any account"
}
```

---

## Health Check

### Server Health

Check if the API is online and responding.

**Endpoint**: `GET /api/game/health`

**Authentication**: None required

**Success Response** (200):
```json
{
  "success": true,
  "status": "online",
  "timestamp": "2025-10-27T16:30:00.000000Z",
  "version": "1.0.0"
}
```

---

## Error Handling

### Standard Error Format

All errors follow this format:

```json
{
  "success": false,
  "error": "Short error description",
  "message": "Detailed error message"
}
```

### HTTP Status Codes

- `200` - Success
- `400` - Bad Request (validation failed, expired code, etc.)
- `401` - Unauthorized (missing API key)
- `403` - Forbidden (invalid API key)
- `404` - Not Found (resource doesn't exist)
- `422` - Unprocessable Entity (validation errors)
- `500` - Internal Server Error

---

## Java Integration Examples

### Setup Dependencies

Ensure you have the necessary HTTP client and JSON library. The existing server uses:
- `java.net.HttpURLConnection` for HTTP requests
- Custom Gson library for JSON parsing

### Example 1: Check Pending Votes

```java
package com.teamgames.endpoints.elvarg;

import com.teamgames.https.Get;
import com.teamgames.lib.gson.Gson;
import java.util.concurrent.ConcurrentHashMap;

public class ElvargVoteAPI {
    private final String apiKey;
    private final String baseUrl = "https://elvarg.io/api/game";

    public ElvargVoteAPI(String apiKey) {
        this.apiKey = apiKey;
    }

    public PendingVotesResponse getPendingVotes(String username) throws Exception {
        String endpoint = baseUrl + "/votes/pending/" + username;
        String response = Get.sendGetData(endpoint, apiKey);

        Gson gson = new Gson();
        return gson.fromJson(response, PendingVotesResponse.class);
    }
}

class PendingVotesResponse {
    public boolean success;
    public String player;
    public int total_votes;
    public VoteInfo[] votes;

    static class VoteInfo {
        public int id;
        public String vote_site;
        public String voted_on;
        public int reward_amount;
    }
}
```

### Example 2: Claim Vote Rewards

```java
import com.teamgames.https.Post;
import java.util.concurrent.ConcurrentHashMap;

public ClaimVoteResponse claimVotes(String username, int[] voteIds) throws Exception {
    final ConcurrentHashMap<String, Object> params = new ConcurrentHashMap<>();
    params.put("username", username);
    params.put("vote_ids", voteIds);

    final Gson gson = new Gson();
    final String endpoint = "votes/claim";
    final String response = Post.sendPostData(params, endpoint, apiKey);

    return gson.fromJson(response, ClaimVoteResponse.class);
}

class ClaimVoteResponse {
    public boolean success;
    public String message;
    public String player;
    public int votes_claimed;
    public int total_reward;
    public int[] claimed_vote_ids;
}
```

### Example 3: Get Pending Donations

```java
public PendingDonationsResponse getPendingDonations(String username) throws Exception {
    String endpoint = baseUrl + "/donations/pending/" + username;
    String response = Get.sendGetData(endpoint, apiKey);

    Gson gson = new Gson();
    return gson.fromJson(response, PendingDonationsResponse.class);
}

class PendingDonationsResponse {
    public boolean success;
    public String player;
    public int total_orders;
    public OrderInfo[] orders;

    static class OrderInfo {
        public int order_id;
        public ItemInfo[] items;
        public int total_cents;
        public String created_at;
    }

    static class ItemInfo {
        public int id;
        public String name;
        public int qty;
        public int price;
    }
}
```

### Example 4: Deliver Donation Items

```java
public DeliverResponse deliverDonations(String username, int[] orderIds) throws Exception {
    final ConcurrentHashMap<String, Object> params = new ConcurrentHashMap<>();
    params.put("username", username);
    params.put("order_ids", orderIds);

    final Gson gson = new Gson();
    final String endpoint = "donations/deliver";
    final String response = Post.sendPostData(params, endpoint, apiKey);

    return gson.fromJson(response, DeliverResponse.class);
}

class DeliverResponse {
    public boolean success;
    public String message;
    public String player;
    public int orders_delivered;
    public int[] delivered_order_ids;
}
```

### Example 5: Verify Character

```java
public VerifyResponse verifyCharacter(String ign, String code) throws Exception {
    final ConcurrentHashMap<String, Object> params = new ConcurrentHashMap<>();
    params.put("ign", ign);
    params.put("code", code);

    final Gson gson = new Gson();
    final String endpoint = "character/verify";
    final String response = Post.sendPostData(params, endpoint, apiKey);

    return gson.fromJson(response, VerifyResponse.class);
}

class VerifyResponse {
    public boolean success;
    public String message;
    public String ign;
    public int user_id;
    public boolean is_primary;
}
```

### Example 6: Get Player Data

```java
public PlayerDataResponse getPlayerData(String username) throws Exception {
    String endpoint = baseUrl + "/player/" + username;
    String response = Get.sendGetData(endpoint, apiKey);

    Gson gson = new Gson();
    return gson.fromJson(response, PlayerDataResponse.class);
}

class PlayerDataResponse {
    public boolean success;
    public boolean linked;
    public PlayerInfo player;
    public Statistics statistics;

    static class PlayerInfo {
        public String ign;
        public int user_id;
        public String email;
        public boolean is_primary;
        public String linked_at;
    }

    static class Statistics {
        public int total_votes;
        public int pending_votes;
        public int total_purchases;
        public int pending_deliveries;
    }
}
```

### Creating a GET Utility (if needed)

If your server doesn't have a GET utility, here's one based on your Post.java:

```java
package com.teamgames.https;

import java.io.BufferedReader;
import java.io.InputStreamReader;
import java.io.Reader;
import java.net.HttpURLConnection;
import java.net.URL;

public class Get {
    public static String sendGetData(String url, String apiKey) throws Exception {
        URL urlObj = new URL(url);
        HttpURLConnection conn = (HttpURLConnection) urlObj.openConnection();

        conn.setRequestMethod("GET");
        conn.setRequestProperty("X-API-Key", apiKey);
        conn.setRequestProperty("Accept", "application/json");
        conn.setRequestProperty("Content-Type", "application/json");

        Reader in = new BufferedReader(new InputStreamReader(conn.getInputStream(), "UTF-8"));
        StringBuilder response = new StringBuilder();
        for (int c; (c = in.read()) >= 0;) {
            response.append((char) c);
        }
        in.close();
        return response.toString();
    }
}
```

---

## Implementation Workflow

### Vote Reward Flow

1. Player votes on a toplist website
2. Toplist sends webhook to `/vote/callback` (already implemented)
3. Vote record created with `claimed = false`
4. Player logs into game server
5. Game server calls `GET /api/game/votes/pending/{username}`
6. If votes found, display notification to player
7. Player claims rewards in-game
8. Game server calls `POST /api/game/votes/claim` with vote IDs
9. Game server gives rewards to player
10. API marks votes as `claimed = true`

### Donation Delivery Flow

1. Player purchases items on website
2. Stripe processes payment
3. Webhook marks order as `status = completed, delivered = false`
4. Player logs into game server
5. Game server calls `GET /api/game/donations/pending/{username}`
6. If orders found, deliver items to player
7. Game server calls `POST /api/game/donations/deliver` with order IDs
8. API marks orders as `delivered = true`

### Character Linking Flow

1. Player creates account on website
2. Player clicks "Link Character" button
3. Website calls `POST /api/game/character/generate-code`
4. Website displays 6-digit code to player
5. Player types `/verify 123456` in-game
6. Game server calls `POST /api/game/character/verify`
7. API verifies code and links character
8. Player now has linked account benefits

---

## Security Considerations

1. **API Key**: Keep your API key secret. Store it in environment variables, not in code.
2. **Rate Limiting**: Consider implementing rate limiting if needed (currently not implemented).
3. **HTTPS Only**: All API calls must use HTTPS in production.
4. **Input Validation**: All endpoints validate input to prevent injection attacks.
5. **SQL Injection**: Laravel's Eloquent ORM protects against SQL injection.
6. **CSRF Protection**: API routes are exempt from CSRF (configured in `bootstrap/app.php`).

---

## Testing

### Using cURL

**Test Health Check**:
```bash
curl https://elvarg.io/api/game/health
```

**Test Pending Votes** (with API key):
```bash
curl -H "X-API-Key: your-api-key" \
     https://elvarg.io/api/game/votes/pending/Zezima
```

**Test Claim Votes**:
```bash
curl -X POST \
     -H "X-API-Key: your-api-key" \
     -H "Content-Type: application/json" \
     -d '{"username":"Zezima","vote_ids":[1,2,3]}' \
     https://elvarg.io/api/game/votes/claim
```

### Using Postman

1. Create a new collection "Elvarg Game API"
2. Add environment variable `API_KEY` with your key
3. Set header `X-API-Key: {{API_KEY}}` for all requests
4. Import the endpoints from this documentation

---

## Support

For API issues or questions:
- Check Laravel logs: `storage/logs/laravel.log`
- Enable debug mode temporarily: `APP_DEBUG=true` in `.env`
- Contact development team

---

**Last Updated**: October 27, 2025
**Maintained By**: Elvarg Development Team
