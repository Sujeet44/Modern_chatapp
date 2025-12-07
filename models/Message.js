import mongoose from 'mongoose';

const messageSchema = new mongoose.Schema({
  sender: { type: String, required: true },
  receiver: { type: String, required: true },
  text: { type: String },
  room: { type: String, required: true },
  isGroup: { type: Boolean, default: false },
  isGlobal: { type: Boolean, default: false },
  isSystem: { type: Boolean, default: false },
  timestamp: { type: Date, default: Date.now },
  readBy: [{ 
    username: { type: String },
    readAt: { type: Date }
  }],
  // Add these for file attachments
  files: [{
    name: { type: String },
    url: { type: String },
    type: { type: String },
    size: { type: Number }
  }],
  hasAttachment: { type: Boolean, default: false }
});

// Add index for recent chats query
messageSchema.index({ room: 1, timestamp: -1 });

export default mongoose.model('Message', messageSchema);