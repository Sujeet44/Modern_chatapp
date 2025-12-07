import express from "express";
import jwt from "jsonwebtoken";
import bcrypt from "bcryptjs";
import User from "../models/User.js";

const router = express.Router();

router.post("/register", async (req, res) => {
  try {
    const { name, email, password } = req.body;

    // Check if user already exists
    const existingUser = await User.findOne({ $or: [{ email }, { name }] });
    if (existingUser) {
      return res.json({ 
        success: false, 
        message: "Username or email already exists" 
      });
    }

    const hashed = await bcrypt.hash(password, 10);
    await User.create({ 
      name, 
      email, 
      password: hashed,
      notificationSettings: {
        enabled: true,
        sound: true,
        desktop: true
      }
    });

    res.json({ success: true, message: "User registered successfully" });
  } catch (err) {
    res.json({ success: false, message: err.message });
  }
});

router.post("/login", async (req, res) => {
  const { email, password } = req.body;
  const user = await User.findOne({ email });

  if (!user) return res.json({ success: false, message: "Invalid credentials" });

  const match = await bcrypt.compare(password, user.password);
  if (!match) return res.json({ success: false, message: "Invalid credentials" });

  const token = jwt.sign({ id: user._id, username: user.name }, "SECRET", { expiresIn: "1d" });

  res.json({
    success: true,
    token,
    username: user.name,
    userId: user._id,
    notificationSettings: user.notificationSettings
  });
});

// Update notification settings
router.post("/updateNotifications", async (req, res) => {
  try {
    const { username, settings } = req.body;
    
    const user = await User.findOne({ name: username });
    if (!user) {
      return res.json({ success: false, message: "User not found" });
    }
    
    user.notificationSettings = {
      ...user.notificationSettings,
      ...settings
    };
    
    await user.save();
    
    res.json({ 
      success: true, 
      message: "Notification settings updated",
      notificationSettings: user.notificationSettings
    });
  } catch (err) {
    res.json({ success: false, message: err.message });
  }
});

export default router;