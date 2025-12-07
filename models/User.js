import mongoose from "mongoose";

const userSchema = new mongoose.Schema({
  name: {
    type: String,
    required: true,
    unique: true,
    trim: true,
  },
  email: {
    type: String,
    required: true,
    unique: true,
    lowercase: true,
  },
  password: {
    type: String,
    required: true,
  },
  // Add profile information
  profile: {
    avatar: {
      type: String,
      default: "https://cdn-icons-png.flaticon.com/512/149/149071.png"
    },
    bio: {
      type: String,
      default: "Hello! I'm using ChatApp."
    },
    status: {
      type: String,
      default: "Available"
    },
    lastSeen: {
      type: Date,
      default: Date.now
    },
    joinedAt: {
      type: Date,
      default: Date.now
    }
  },
  notificationSettings: {
    enabled: { type: Boolean, default: true },
    sound: { type: Boolean, default: true },
    desktop: { type: Boolean, default: true }
  }
}, { timestamps: true });

const User = mongoose.model("User", userSchema);

export default User;