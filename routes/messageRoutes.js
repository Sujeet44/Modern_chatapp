import express from "express";
import Message from "../models/Message.js";

const router = express.Router();

// Get global messages (NO pagination as requested)
router.get("/global", async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  try {
    // Get all global messages, sorted by timestamp (oldest first)
    const msgs = await Message.find({ isGlobal: true })
      .sort({ timestamp: 1 })  // oldest first for proper display
      .limit(100);  // limit to 100 messages to prevent overload

    res.json(msgs);
  } catch (err) {
    console.error("Error fetching global messages:", err);
    res.status(500).json({ error: "Failed to load messages" });
  }
});

// Get group messages
router.get("/group/:groupName", async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  try {
    const { groupName } = req.params;
    const msgs = await Message.find({ 
      room: groupName, 
      isGroup: true 
    })
      .sort({ timestamp: 1 })
      .limit(100);

    res.json(msgs);
  } catch (err) {
    console.error("Error fetching group messages:", err);
    res.status(500).json({ error: "Failed to load group messages" });
  }
});

// Get private messages
router.get("/private/:user1/:user2", async (req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  try {
    const { user1, user2 } = req.params;
    const room = [user1, user2].sort().join("_");
    const msgs = await Message.find({ room })
      .sort({ timestamp: 1 })
      .limit(100);

    res.json(msgs);
  } catch (err) {
    console.error("Error fetching private messages:", err);
    res.status(500).json({ error: "Failed to load private messages" });
  }
});

export default router;