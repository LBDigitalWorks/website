# Highscore Integration Guide

This document explains how to integrate your Elvarg game server with the website's highscore system.

## Overview

The website provides REST API endpoints for the game server to:
- **Update player highscores** when they gain experience
- **Retrieve player highscore data** for display in-game

## API Endpoints

### 1. Update Highscore

**Endpoint**: `POST /api/game/highscores/update`

**Authentication**: Requires `X-API-Key` header

**Request Body**:
```json
{
  "username": "PlayerName",
  "mode": "normal",
  "total_xp": 123456789,
  "total_level": 2277,
  "combat_level": 126,
  "attack_xp": 13034431,
  "defence_xp": 13034431,
  "strength_xp": 13034431,
  "hitpoints_xp": 13034431,
  "ranged_xp": 13034431,
  "prayer_xp": 13034431,
  "magic_xp": 13034431,
  "cooking_xp": 13034431,
  "woodcutting_xp": 13034431,
  "fletching_xp": 13034431,
  "fishing_xp": 13034431,
  "firemaking_xp": 13034431,
  "crafting_xp": 13034431,
  "smithing_xp": 13034431,
  "mining_xp": 13034431,
  "herblore_xp": 13034431,
  "agility_xp": 13034431,
  "thieving_xp": 13034431,
  "slayer_xp": 13034431,
  "farming_xp": 13034431,
  "runecraft_xp": 13034431,
  "hunter_xp": 13034431,
  "construction_xp": 13034431
}
```

**Response (Success)**:
```json
{
  "success": true,
  "message": "Highscore updated successfully",
  "player": "PlayerName",
  "total_xp": 123456789,
  "total_level": 2277
}
```

**Validation Rules**:
- `username`: Required, max 128 characters
- `mode`: Required, must be one of: `normal`, `ironman`, `hardcore`, `ultimate`
- `total_xp`: Required, integer, minimum 0
- `total_level`: Required, integer, 0-2277
- `combat_level`: Required, integer, 3-126
- All skill XP fields: Required, integer, minimum 0

---

### 2. Get Player Highscore

**Endpoint**: `GET /api/game/highscores/{username}`

**Authentication**: Requires `X-API-Key` header

**Response (Success)**:
```json
{
  "success": true,
  "player": {
    "username": "PlayerName",
    "mode": "normal",
    "total_xp": 123456789,
    "total_level": 2277,
    "combat_level": 126,
    "skills": {
      "attack": {
        "xp": 13034431,
        "level": 99
      },
      "defence": {
        "xp": 13034431,
        "level": 99
      },
      ... (all 23 skills)
    },
    "last_updated": "2025-10-27T12:00:00.000000Z"
  }
}
```

**Response (Not Found)**:
```json
{
  "success": false,
  "error": "Player not found in highscores"
}
```

---

## Java Integration Examples

### 1. Add Response Model

Create `HighscoreUpdateResponse.java`:

```java
package live.elvarg.rebirth.web.responses;

public class HighscoreUpdateResponse {
    public boolean success;
    public String message;
    public String player;
    public long total_xp;
    public int total_level;
}
```

### 2. Add Method to ElvargWebAPI

Add this method to your `ElvargWebAPI.java` class:

```java
/**
 * Update highscore for a player
 */
public HighscoreUpdateResponse updateHighscore(
    String username,
    String mode,
    long totalXp,
    int totalLevel,
    int combatLevel,
    Map<String, Long> skillXp
) throws Exception {
    JsonObject body = new JsonObject();
    body.addProperty("username", username);
    body.addProperty("mode", mode);
    body.addProperty("total_xp", totalXp);
    body.addProperty("total_level", totalLevel);
    body.addProperty("combat_level", combatLevel);

    // Add all skill XP values
    for (Map.Entry<String, Long> entry : skillXp.entrySet()) {
        body.addProperty(entry.getKey() + "_xp", entry.getValue());
    }

    String response = http.post("/highscores/update", body.toString());
    return gson.fromJson(response, HighscoreUpdateResponse.class);
}
```

### 3. Update Highscores on Logout

Example implementation in your Player logout handler:

```java
package live.elvarg.rebirth.entity.impl.player;

import live.elvarg.rebirth.web.responses.HighscoreUpdateResponse;
import java.util.HashMap;
import java.util.Map;

public class Player {

    public void onLogout() {
        // ... existing logout code ...

        // Update highscores
        updateHighscores();
    }

    private void updateHighscores() {
        try {
            String username = getUsername();
            String mode = getGameMode().name().toLowerCase(); // "normal", "ironman", etc.

            // Calculate total XP and level
            long totalXp = 0;
            int totalLevel = 0;
            Map<String, Long> skillXp = new HashMap<>();

            // Skill names matching the API
            String[] skills = {
                "attack", "defence", "strength", "hitpoints", "ranged",
                "prayer", "magic", "cooking", "woodcutting", "fletching",
                "fishing", "firemaking", "crafting", "smithing", "mining",
                "herblore", "agility", "thieving", "slayer", "farming",
                "runecraft", "hunter", "construction"
            };

            // Gather skill data
            for (String skill : skills) {
                long xp = getSkillManager().getExperience(Skill.valueOf(skill.toUpperCase()));
                int level = getSkillManager().getCurrentLevel(Skill.valueOf(skill.toUpperCase()));

                skillXp.put(skill, xp);
                totalXp += xp;
                totalLevel += level;
            }

            int combatLevel = getSkillManager().getCombatLevel();

            // Send update to website
            HighscoreUpdateResponse response = ElvargServer.getWebAPI()
                .updateHighscore(username, mode, totalXp, totalLevel, combatLevel, skillXp);

            if (response.success) {
                System.out.println("Highscore updated for " + username);
            } else {
                System.err.println("Failed to update highscore: " + response.message);
            }

        } catch (Exception e) {
            System.err.println("Error updating highscore: " + e.getMessage());
            e.printStackTrace();
        }
    }
}
```

### 4. Alternative: Update on Level Up

For more real-time updates, you can also update highscores when a player levels up:

```java
public class SkillManager {

    public void addExperience(Skill skill, int exp) {
        int oldLevel = getCurrentLevel(skill);

        // ... existing experience addition code ...

        int newLevel = getCurrentLevel(skill);

        // If player leveled up, update highscores
        if (newLevel > oldLevel) {
            player.updateHighscores();
        }
    }
}
```

---

## Best Practices

### 1. **When to Update Highscores**

**Recommended approaches:**

- ✅ **On player logout** - Most reliable, single update per session
- ✅ **On level up** - More real-time, but more API calls
- ✅ **Every X minutes** - Background task that updates all online players
- ❌ **On every XP gain** - Too many API calls, avoid this

### 2. **Error Handling**

Always wrap highscore updates in try-catch blocks. If the website is down, the game server should continue functioning normally.

```java
try {
    updateHighscores();
} catch (Exception e) {
    // Log error but don't crash
    System.err.println("Failed to update highscore: " + e.getMessage());
}
```

### 3. **Rate Limiting**

Consider implementing a cooldown to prevent spam:

```java
private long lastHighscoreUpdate = 0;
private static final long HIGHSCORE_COOLDOWN = 60000; // 1 minute

public void updateHighscores() {
    long now = System.currentTimeMillis();
    if (now - lastHighscoreUpdate < HIGHSCORE_COOLDOWN) {
        return; // Too soon
    }

    try {
        // ... update code ...
        lastHighscoreUpdate = now;
    } catch (Exception e) {
        // ...
    }
}
```

### 4. **Batch Updates**

For efficiency, you can batch update multiple players:

```java
public class HighscoreUpdateTask implements Runnable {
    @Override
    public void run() {
        for (Player player : World.getPlayers()) {
            if (player != null && player.isRegistered()) {
                player.updateHighscores();

                // Small delay between updates
                try {
                    Thread.sleep(100);
                } catch (InterruptedException e) {
                    break;
                }
            }
        }
    }
}

// Schedule to run every 5 minutes
scheduledExecutor.scheduleAtFixedRate(
    new HighscoreUpdateTask(),
    5, 5, TimeUnit.MINUTES
);
```

---

## Game Modes

The API supports the following game modes:

- `normal` - Regular accounts
- `ironman` - Ironman accounts
- `hardcore` - Hardcore ironman accounts
- `ultimate` - Ultimate ironman accounts

Make sure your game server sends the correct mode value for each player.

---

## Database Schema

The highscores table structure (for reference):

```sql
CREATE TABLE highscores (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(128) UNIQUE,
    mode VARCHAR(32) DEFAULT 'normal',
    total_xp BIGINT DEFAULT 0,
    total_level INT DEFAULT 0,
    combat_level INT DEFAULT 3,
    attack_xp BIGINT DEFAULT 0,
    defence_xp BIGINT DEFAULT 0,
    -- ... (all 23 skills)
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX idx_total_xp (total_xp),
    INDEX idx_mode (mode)
);
```

---

## Testing

### Test with cURL

```bash
curl -X POST https://your-domain.com/api/game/highscores/update \
  -H "X-API-Key: your-api-key" \
  -H "Content-Type: application/json" \
  -d '{
    "username": "TestPlayer",
    "mode": "normal",
    "total_xp": 1000,
    "total_level": 50,
    "combat_level": 10,
    "attack_xp": 100,
    "defence_xp": 100,
    "strength_xp": 100,
    "hitpoints_xp": 1154,
    "ranged_xp": 0,
    "prayer_xp": 0,
    "magic_xp": 0,
    "cooking_xp": 0,
    "woodcutting_xp": 0,
    "fletching_xp": 0,
    "fishing_xp": 0,
    "firemaking_xp": 0,
    "crafting_xp": 0,
    "smithing_xp": 0,
    "mining_xp": 0,
    "herblore_xp": 0,
    "agility_xp": 0,
    "thieving_xp": 0,
    "slayer_xp": 0,
    "farming_xp": 0,
    "runecraft_xp": 0,
    "hunter_xp": 0,
    "construction_xp": 0
  }'
```

### Verify on Website

After updating, you can view the player on the highscores page:
`https://your-domain.com/highscores?mode=normal&skill=overall`

---

## Summary

The highscore integration is straightforward:

1. ✅ **Gather player skill data** (XP values for all 23 skills)
2. ✅ **Calculate totals** (total XP, total level, combat level)
3. ✅ **Send POST request** to `/api/game/highscores/update`
4. ✅ **Handle response** (log success/errors)

The website handles:
- Storing the data in the database
- Calculating levels from XP
- Displaying on the highscores page
- Ranking players by skill/mode

**No complex logic needed on the game server side!**
