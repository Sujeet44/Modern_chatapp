// In your routes file (e.g., routes.js)
import Message from "../models/Message.js";

// Get global messages with pagination
export const getGlobalMessages = async (req, res) => {
  try {
    const page = parseInt(req.query.page) || 1;
    const limit = 50;
    const skip = (page - 1) * limit;
    
    const messages = await Message.find({ isGlobal: true })
      .sort({ timestamp: -1 })
      .skip(skip)
      .limit(limit)
      .lean();
    
    // Reverse to show oldest first
    const reversedMessages = messages.reverse();
    res.json(reversedMessages);
    
  } catch (err) {
    console.error("Error fetching global messages:", err);
    res.status(500).json({ error: "Failed to load messages" });
  }
};

// Get group messages
export const getGroupMessages = async (req, res) => {
  try {
    const { groupName } = req.params;
    const page = parseInt(req.query.page) || 1;
    const limit = 50;
    const skip = (page - 1) * limit;
    
    const messages = await Message.find({ 
      room: groupName, 
      isGroup: true 
    })
      .sort({ timestamp: -1 })
      .skip(skip)
      .limit(limit)
      .lean();
    
    // Reverse to show oldest first
    const reversedMessages = messages.reverse();
    res.json(reversedMessages);
    
  } catch (err) {
    console.error("Error fetching group messages:", err);
    res.status(500).json({ error: "Failed to load group messages" });
  }
};

// Get private messages
export const getPrivateMessages = async (req, res) => {
  try {
    const { user1, user2 } = req.params;
    const room = [user1, user2].sort().join("_");
    const page = parseInt(req.query.page) || 1;
    const limit = 50;
    const skip = (page - 1) * limit;
    
    const messages = await Message.find({ room })
      .sort({ timestamp: -1 })
      .skip(skip)
      .limit(limit)
      .lean();
    
    const reversedMessages = messages.reverse();
    res.json(reversedMessages);
    
  } catch (err) {
    console.error("Error fetching private messages:", err);
    res.status(500).json({ error: "Failed to load private messages" });
  }
};