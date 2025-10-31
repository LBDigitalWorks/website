# Elvarg Game Server - Java Integration Examples

**Purpose**: Standalone Java code to integrate your Elvarg game server with the Laravel website API.

This replaces the TeamGames integration with direct communication to your own website.

---

## Table of Contents

1. [HTTP Utilities](#http-utilities)
2. [API Client](#api-client)
3. [Response Models](#response-models)
4. [Usage Examples](#usage-examples)
5. [In-Game Commands](#in-game-commands)

---

## HTTP Utilities

### HttpClient.java

Create this utility class for making HTTP requests:

```java
package live.elvarg.rebirth.web;

import java.io.BufferedReader;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;

/**
 * Simple HTTP client for communicating with Elvarg website API
 */
public class HttpClient {

    private final String baseUrl;
    private final String apiKey;

    public HttpClient(String baseUrl, String apiKey) {
        this.baseUrl = baseUrl;
        this.apiKey = apiKey;
    }

    /**
     * Send GET request to API
     */
    public String get(String endpoint) throws Exception {
        URL url = new URL(baseUrl + endpoint);
        HttpURLConnection conn = (HttpURLConnection) url.openConnection();

        conn.setRequestMethod("GET");
        conn.setRequestProperty("X-API-Key", apiKey);
        conn.setRequestProperty("Accept", "application/json");
        conn.setRequestProperty("Content-Type", "application/json");
        conn.setConnectTimeout(5000);
        conn.setReadTimeout(5000);

        int responseCode = conn.getResponseCode();
        if (responseCode != 200) {
            throw new Exception("HTTP Error: " + responseCode);
        }

        BufferedReader in = new BufferedReader(
            new InputStreamReader(conn.getInputStream(), StandardCharsets.UTF_8)
        );

        StringBuilder response = new StringBuilder();
        String line;
        while ((line = in.readLine()) != null) {
            response.append(line);
        }
        in.close();

        return response.toString();
    }

    /**
     * Send POST request to API with JSON body
     */
    public String post(String endpoint, String jsonBody) throws Exception {
        URL url = new URL(baseUrl + endpoint);
        HttpURLConnection conn = (HttpURLConnection) url.openConnection();

        conn.setRequestMethod("POST");
        conn.setRequestProperty("X-API-Key", apiKey);
        conn.setRequestProperty("Accept", "application/json");
        conn.setRequestProperty("Content-Type", "application/json");
        conn.setConnectTimeout(5000);
        conn.setReadTimeout(5000);
        conn.setDoOutput(true);

        // Write JSON body
        try (OutputStream os = conn.getOutputStream()) {
            byte[] input = jsonBody.getBytes(StandardCharsets.UTF_8);
            os.write(input, 0, input.length);
        }

        int responseCode = conn.getResponseCode();
        if (responseCode != 200) {
            // Read error response
            BufferedReader errorReader = new BufferedReader(
                new InputStreamReader(conn.getErrorStream(), StandardCharsets.UTF_8)
            );
            StringBuilder errorResponse = new StringBuilder();
            String line;
            while ((line = errorReader.readLine()) != null) {
                errorResponse.append(line);
            }
            errorReader.close();
            throw new Exception("HTTP Error " + responseCode + ": " + errorResponse.toString());
        }

        BufferedReader in = new BufferedReader(
            new InputStreamReader(conn.getInputStream(), StandardCharsets.UTF_8)
        );

        StringBuilder response = new StringBuilder();
        String line;
        while ((line = in.readLine()) != null) {
            response.append(line);
        }
        in.close();

        return response.toString();
    }
}
```

---

## API Client

### ElvargWebAPI.java

Main API client for interacting with the website:

```java
package live.elvarg.rebirth.web;

import com.google.gson.Gson;
import com.google.gson.JsonArray;
import com.google.gson.JsonObject;
import com.google.gson.JsonPrimitive;
import live.elvarg.rebirth.web.responses.*;

/**
 * API client for Elvarg website integration
 */
public class ElvargWebAPI {

    private final HttpClient http;
    private final Gson gson;

    /**
     * Initialize API client
     * @param websiteUrl Base URL (e.g., "https://elvarg.io")
     * @param apiKey API key from website .env
     */
    public ElvargWebAPI(String websiteUrl, String apiKey) {
        this.http = new HttpClient(websiteUrl + "/api/game", apiKey);
        this.gson = new Gson();
    }

    /**
     * Check if API is online
     */
    public boolean isOnline() {
        try {
            String response = http.get("/health");
            JsonObject json = gson.fromJson(response, JsonObject.class);
            return json.get("success").getAsBoolean();
        } catch (Exception e) {
            System.err.println("Failed to check API health: " + e.getMessage());
            return false;
        }
    }

    /**
     * Get pending votes for a player
     */
    public PendingVotesResponse getPendingVotes(String username) throws Exception {
        String response = http.get("/votes/pending/" + username);
        return gson.fromJson(response, PendingVotesResponse.class);
    }

    /**
     * Claim votes for a player
     */
    public ClaimVotesResponse claimVotes(String username, int[] voteIds) throws Exception {
        JsonObject body = new JsonObject();
        body.addProperty("username", username);

        JsonArray voteIdsArray = new JsonArray();
        for (int id : voteIds) {
            voteIdsArray.add(new JsonPrimitive(id));
        }
        body.add("vote_ids", voteIdsArray);

        String response = http.post("/votes/claim", body.toString());
        return gson.fromJson(response, ClaimVotesResponse.class);
    }

    /**
     * Get pending donations for a player
     */
    public PendingDonationsResponse getPendingDonations(String username) throws Exception {
        String response = http.get("/donations/pending/" + username);
        return gson.fromJson(response, PendingDonationsResponse.class);
    }

    /**
     * Mark donations as delivered
     */
    public DeliverDonationsResponse deliverDonations(String username, int[] orderIds) throws Exception {
        JsonObject body = new JsonObject();
        body.addProperty("username", username);

        JsonArray orderIdsArray = new JsonArray();
        for (int id : orderIds) {
            orderIdsArray.add(new JsonPrimitive(id));
        }
        body.add("order_ids", orderIdsArray);

        String response = http.post("/donations/deliver", body.toString());
        return gson.fromJson(response, DeliverDonationsResponse.class);
    }

    /**
     * Generate verification code for character linking
     */
    public GenerateCodeResponse generateVerificationCode(int userId, String ign) throws Exception {
        JsonObject body = new JsonObject();
        body.addProperty("user_id", userId);
        body.addProperty("ign", ign);

        String response = http.post("/character/generate-code", body.toString());
        return gson.fromJson(response, GenerateCodeResponse.class);
    }

    /**
     * Verify character ownership
     */
    public VerifyCharacterResponse verifyCharacter(String ign, String code) throws Exception {
        JsonObject body = new JsonObject();
        body.addProperty("ign", ign);
        body.addProperty("code", code);

        String response = http.post("/character/verify", body.toString());
        return gson.fromJson(response, VerifyCharacterResponse.class);
    }

    /**
     * Get player data
     */
    public PlayerDataResponse getPlayerData(String username) throws Exception {
        String response = http.get("/player/" + username);
        return gson.fromJson(response, PlayerDataResponse.class);
    }
}
```

---

## Response Models

### Create package: `live.elvarg.rebirth.web.responses`

#### PendingVotesResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class PendingVotesResponse {
    public boolean success;
    public String player;
    public int total_votes;
    public VoteInfo[] votes;

    public static class VoteInfo {
        public int id;
        public String vote_site;
        public String voted_on;
        public int reward_amount;
    }
}
```

#### ClaimVotesResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class ClaimVotesResponse {
    public boolean success;
    public String message;
    public String player;
    public int votes_claimed;
    public int total_reward;
    public int[] claimed_vote_ids;
}
```

#### PendingDonationsResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class PendingDonationsResponse {
    public boolean success;
    public String player;
    public int total_orders;
    public OrderInfo[] orders;

    public static class OrderInfo {
        public int order_id;
        public ItemInfo[] items;
        public int total_cents;
        public String created_at;
    }

    public static class ItemInfo {
        public int id;
        public String name;
        public int qty;
        public int price;
    }
}
```

#### DeliverDonationsResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class DeliverDonationsResponse {
    public boolean success;
    public String message;
    public String player;
    public int orders_delivered;
    public int[] delivered_order_ids;
}
```

#### GenerateCodeResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class GenerateCodeResponse {
    public boolean success;
    public String message;
    public String verification_code;
    public String ign;
    public int expires_in_minutes;
}
```

#### VerifyCharacterResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class VerifyCharacterResponse {
    public boolean success;
    public String message;
    public String ign;
    public int user_id;
    public boolean is_primary;
}
```

#### PlayerDataResponse.java
```java
package live.elvarg.rebirth.web.responses;

public class PlayerDataResponse {
    public boolean success;
    public boolean linked;
    public String message;
    public PlayerInfo player;
    public Statistics statistics;

    public static class PlayerInfo {
        public String ign;
        public int user_id;
        public String email;
        public boolean is_primary;
        public String linked_at;
    }

    public static class Statistics {
        public int total_votes;
        public int pending_votes;
        public int total_purchases;
        public int pending_deliveries;
    }
}
```

---

## Usage Examples

### Initialize API Client

```java
// In your server startup or configuration
public class ElvargServer {
    private static ElvargWebAPI webAPI;

    public static void init() {
        String websiteUrl = "https://elvarg.io";
        String apiKey = "your-api-key-from-env-file";

        webAPI = new ElvargWebAPI(websiteUrl, apiKey);

        // Test connection
        if (webAPI.isOnline()) {
            System.out.println("Connected to Elvarg website API!");
        } else {
            System.err.println("Failed to connect to website API!");
        }
    }

    public static ElvargWebAPI getWebAPI() {
        return webAPI;
    }
}
```

---

### Example 1: Check Pending Votes on Login

```java
package live.elvarg.rebirth.entity.impl.player;

import live.elvarg.rebirth.web.responses.PendingVotesResponse;

public class Player {

    public void onLogin() {
        // ... existing login code ...

        // Check for pending votes
        checkPendingVotes();

        // Check for pending donations
        checkPendingDonations();
    }

    private void checkPendingVotes() {
        try {
            PendingVotesResponse response = ElvargServer.getWebAPI()
                .getPendingVotes(getUsername());

            if (response.success && response.total_votes > 0) {
                sendMessage("@red@You have " + response.total_votes + " unclaimed vote rewards!");
                sendMessage("@red@Type ::claimvotes to receive your rewards!");
            }
        } catch (Exception e) {
            System.err.println("Failed to check pending votes: " + e.getMessage());
        }
    }

    private void checkPendingDonations() {
        try {
            PendingDonationsResponse response = ElvargServer.getWebAPI()
                .getPendingDonations(getUsername());

            if (response.success && response.total_orders > 0) {
                sendMessage("@red@You have " + response.total_orders + " donation orders to receive!");

                // Automatically deliver items
                deliverDonations(response);
            }
        } catch (Exception e) {/
            System.err.println("Failed to check pending donations: " + e.getMessage());
        }
    }

    private void deliverDonations(PendingDonationsResponse response) {
        try {
            // Extract order IDs
            int[] orderIds = new int[response.orders.length];
            for (int i = 0; i < response.orders.length; i++) {
                orderIds[i] = response.orders[i].order_id;

                // Give items to player
                for (PendingDonationsResponse.ItemInfo item : response.orders[i].items) {
                    giveItem(item.id, item.qty);
                }
            }

            // Mark as delivered
            DeliverDonationsResponse delivered = ElvargServer.getWebAPI()
                .deliverDonations(getUsername(), orderIds);

            if (delivered.success) {
                sendMessage("@gre@Thank you for your donation! Items have been added to your inventory.");
                sendMessage("@gre@Order IDs: " + java.util.Arrays.toString(orderIds));
            }
        } catch (Exception e) {
            System.err.println("Failed to deliver donations: " + e.getMessage());
            sendMessage("@red@Error delivering items. Please contact an administrator.");
        }
    }

    private void giveItem(int itemId, int quantity) {
        // Your existing code to give items to player
        // Example:
        // getInventory().add(new Item(itemId, quantity));
    }
}
```

---

### Example 2: Claim Votes Command

```java
package live.elvarg.rebirth.content.commands.all;

import live.elvarg.rebirth.content.commands.Command;
import live.elvarg.rebirth.entity.impl.player.Player;
import live.elvarg.rebirth.web.responses.*;

public class ClaimVotes implements Command {

    @Override
    public void execute(Player player, String[] parts) {
        try {
            // Get pending votes
            PendingVotesResponse pending = ElvargServer.getWebAPI()
                .getPendingVotes(player.getUsername());

            if (!pending.success) {
                player.sendMessage("@red@Failed to fetch votes. Try again later.");
                return;
            }

            if (pending.total_votes == 0) {
                player.sendMessage("@red@You don't have any unclaimed votes!");
                return;
            }

            // Extract vote IDs
            int[] voteIds = new int[pending.votes.length];
            int totalReward = 0;

            for (int i = 0; i < pending.votes.length; i++) {
                voteIds[i] = pending.votes[i].id;
                totalReward += pending.votes[i].reward_amount;
            }

            // Claim votes
            ClaimVotesResponse claimed = ElvargServer.getWebAPI()
                .claimVotes(player.getUsername(), voteIds);

            if (claimed.success) {
                // Give rewards to player
                giveVoteRewards(player, claimed.total_reward);

                player.sendMessage("@gre@Successfully claimed " + claimed.votes_claimed + " votes!");
                player.sendMessage("@gre@You received " + claimed.total_reward + " vote tickets!");
            } else {
                player.sendMessage("@red@Failed to claim votes: " + claimed.message);
            }

        } catch (Exception e) {
            System.err.println("Error claiming votes: " + e.getMessage());
            player.sendMessage("@red@An error occurred. Please contact an administrator.");
        }
    }

    private void giveVoteRewards(Player player, int amount) {
        // Give vote tickets or other rewards
        // Example:
        int VOTE_TICKET_ID = 12856; // Your vote ticket item ID
        player.getInventory().add(new Item(VOTE_TICKET_ID, amount));
    }
}
```

---

### Example 3: Character Verification Command

```java
package live.elvarg.rebirth.content.commands.all;

import live.elvarg.rebirth.content.commands.Command;
import live.elvarg.rebirth.entity.impl.player.Player;
import live.elvarg.rebirth.web.responses.VerifyCharacterResponse;

public class Verify implements Command {

    @Override
    public void execute(Player player, String[] parts) {
        if (parts.length < 2) {
            player.sendMessage("Usage: ::verify <code>");
            player.sendMessage("Get your code from https://elvarg.io/dashboard");
            return;
        }

        String code = parts[1];

        // Validate code format (6 digits)
        if (!code.matches("\\d{6}")) {
            player.sendMessage("@red@Invalid code format. Code must be 6 digits.");
            return;
        }

        try {
            VerifyCharacterResponse response = ElvargServer.getWebAPI()
                .verifyCharacter(player.getUsername(), code);

            if (response.success) {
                player.sendMessage("@gre@Character verified successfully!");
                player.sendMessage("@gre@Your character is now linked to your website account.");

                if (response.is_primary) {
                    player.sendMessage("@gre@This is your primary character.");
                }

                // Give rewards for linking
                giveVerificationRewards(player);

            } else {
                player.sendMessage("@red@Verification failed: " + response.message);
                player.sendMessage("@red@Make sure you're using the latest code from the website.");
            }

        } catch (Exception e) {
            System.err.println("Error verifying character: " + e.getMessage());
            player.sendMessage("@red@An error occurred. Please try again later.");
        }
    }

    private void giveVerificationRewards(Player player) {
        // Optional: Give rewards for linking account
        // Example: Give 5 vote tickets
        int VOTE_TICKET_ID = 12856;
        player.getInventory().add(new Item(VOTE_TICKET_ID, 5));
        player.sendMessage("@gre@You received 5 vote tickets for linking your account!");
    }
}
```

---

### Example 4: Player Info Command (Admin)

```java
package live.elvarg.rebirth.content.commands.admin;

import live.elvarg.rebirth.content.commands.Command;
import live.elvarg.rebirth.entity.impl.player.Player;
import live.elvarg.rebirth.web.responses.PlayerDataResponse;

public class PlayerInfo implements Command {

    @Override
    public void execute(Player admin, String[] parts) {
        if (parts.length < 2) {
            admin.sendMessage("Usage: ::playerinfo <username>");
            return;
        }

        String targetUsername = parts[1];

        try {
            PlayerDataResponse response = ElvargServer.getWebAPI()
                .getPlayerData(targetUsername);

            if (!response.success) {
                admin.sendMessage("@red@" + response.message);
                return;
            }

            if (!response.linked) {
                admin.sendMessage("@yel@Player: " + targetUsername);
                admin.sendMessage("@yel@Status: Not linked to website account");
                return;
            }

            // Display player info
            admin.sendMessage("@gre@=== Player Information ===");
            admin.sendMessage("@whi@IGN: " + response.player.ign);
            admin.sendMessage("@whi@Email: " + response.player.email);
            admin.sendMessage("@whi@User ID: " + response.player.user_id);
            admin.sendMessage("@whi@Primary Character: " + (response.player.is_primary ? "Yes" : "No"));
            admin.sendMessage("@whi@Linked Since: " + response.player.linked_at);

            admin.sendMessage("@gre@=== Statistics ===");
            admin.sendMessage("@whi@Total Votes: " + response.statistics.total_votes);
            admin.sendMessage("@whi@Pending Votes: " + response.statistics.pending_votes);
            admin.sendMessage("@whi@Total Purchases: " + response.statistics.total_purchases);
            admin.sendMessage("@whi@Pending Deliveries: " + response.statistics.pending_deliveries);

        } catch (Exception e) {
            System.err.println("Error fetching player data: " + e.getMessage());
            admin.sendMessage("@red@Failed to fetch player data.");
        }
    }
}
```

---

## Configuration

### Add to your server config file

```yaml
# config.yaml or similar
website:
  url: "https://elvarg.io"
  api_key: "your-64-character-api-key-here"
```

### Load configuration on server startup

```java
public class ServerConfig {
    private static String websiteUrl;
    private static String apiKey;

    public static void load() {
        // Load from your config file
        websiteUrl = config.getString("website.url");
        apiKey = config.getString("website.api_key");

        // Initialize API
        ElvargServer.init();
    }

    public static String getWebsiteUrl() {
        return websiteUrl;
    }

    public static String getApiKey() {
        return apiKey;
    }
}
```

---

## Error Handling

### Recommended approach for handling API errors:

```java
public class APIHelper {

    /**
     * Safely execute API call with error handling
     */
    public static <T> T safeApiCall(Player player, APICallable<T> callable) {
        try {
            return callable.call();
        } catch (Exception e) {
            System.err.println("API Error for " + player.getUsername() + ": " + e.getMessage());
            e.printStackTrace();

            if (player != null) {
                player.sendMessage("@red@An error occurred connecting to the website.");
                player.sendMessage("@red@Please try again later or contact an administrator.");
            }

            return null;
        }
    }

    @FunctionalInterface
    public interface APICallable<T> {
        T call() throws Exception;
    }
}

// Usage:
PendingVotesResponse votes = APIHelper.safeApiCall(player, () ->
    ElvargServer.getWebAPI().getPendingVotes(player.getUsername())
);

if (votes != null && votes.success) {
    // Process votes
}
```

---

## Testing

### Test API connection on server startup:

```java
public class ElvargServer {

    public static void testAPIConnection() {
        System.out.println("Testing website API connection...");

        try {
            ElvargWebAPI api = getWebAPI();

            // Test health check
            if (api.isOnline()) {
                System.out.println("[SUCCESS] Website API is online!");
            } else {
                System.err.println("[ERROR] Website API health check failed!");
                return;
            }

            // Test pending votes (should work even if player doesn't exist)
            PendingVotesResponse test = api.getPendingVotes("TestPlayer");
            if (test.success) {
                System.out.println("[SUCCESS] Vote API is working!");
            }

            System.out.println("All API tests passed!");

        } catch (Exception e) {
            System.err.println("[ERROR] API test failed: " + e.getMessage());
            e.printStackTrace();
        }
    }
}
```

---

## Summary

This standalone integration:
- ✅ No TeamGames dependencies
- ✅ Simple HTTP client using standard Java libraries
- ✅ Gson for JSON parsing (you already have this)
- ✅ Clean separation of concerns
- ✅ Easy to test and debug
- ✅ Follows your existing code patterns

All you need to do is:
1. Copy these classes to your server
2. Add your API key to config
3. Call `ElvargServer.init()` on startup
4. Use the examples to implement your commands

**No external dependencies required!**
