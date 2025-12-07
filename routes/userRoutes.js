import express from "express";
import User from "../models/User.js";
import Message from "../models/Message.js"; // ADD THIS IMPORT

const router = express.Router();

// Get user profile
router.get("/profile/:username", async (req, res) => {
  try {
    const { username } = req.params;
    const user = await User.findOne({ name: username }).select('-password');
    
    if (!user) {
      return res.status(404).json({ error: "User not found" });
    }
    
    // Add online status (you'll need to pass this from socket)
    const isOnline = false; // You'll need to get this from your socket controller
    
    res.json({
      ...user.toObject(),
      isOnline: isOnline
    });
  } catch (err) {
    console.error("Error fetching profile:", err);
    res.status(500).json({ error: "Failed to load profile" });
  }
});

// Update user profile
router.post("/profile/update", async (req, res) => {
  try {
    const { username, profileData } = req.body;
    
    const user = await User.findOne({ name: username });
    if (!user) {
      return res.status(404).json({ error: "User not found" });
    }
    
    // Update profile fields
    if (profileData.avatar !== undefined) user.profile.avatar = profileData.avatar;
    if (profileData.bio !== undefined) user.profile.bio = profileData.bio;
    if (profileData.status !== undefined) user.profile.status = profileData.status;
    
    await user.save();
    
    res.json({ 
      success: true, 
      message: "Profile updated successfully",
      profile: user.profile
    });
  } catch (err) {
    console.error("Error updating profile:", err);
    res.status(500).json({ error: "Failed to update profile" });
  }
});

// SIMPLIFIED: Get recent chats for a user
router.get("/recent-chats/:username", async (req, res) => {
  try {
    const { username } = req.params;
    
    // SIMPLIFIED VERSION: Get last 20 messages involving this user
    const recentMessages = await Message.find({
      $or: [
        { sender: username },
        { receiver: username, isGroup: false }
      ]
    })
    .sort({ timestamp: -1 })
    .limit(20)
    .lean();
    
    // Group messages by room/partner
    const recentChats = {};
    recentMessages.forEach(msg => {
      const partner = msg.sender === username ? msg.receiver : msg.sender;
      const room = msg.room;
      
      if (!recentChats[room]) {
        recentChats[room] = {
          room: room,
          partner: partner,
          lastMessage: msg,
          unreadCount: 0,
          lastTimestamp: msg.timestamp
        };
      }
    });
    
    // Convert to array
    const chatArray = Object.values(recentChats);
    
    // Sort by timestamp
    chatArray.sort((a, b) => new Date(b.lastTimestamp) - new Date(a.lastTimestamp));
    
    res.json({
      privateChats: chatArray,
      groups: [] // Add groups later
    });
  } catch (err) {
    console.error("Error fetching recent chats:", err);
    res.status(500).json({ error: "Failed to load recent chats" });
  }
});

// Get all users (for searching)
router.get("/all", async (req, res) => {
  try {
    const users = await User.find({}).select('name profile.avatar profile.bio');
    res.json(users);
  } catch (err) {
    console.error("Error fetching users:", err);
    res.status(500).json({ error: "Failed to load users" });
  }
});

export default router;