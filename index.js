import express from "express";
import { connectDB } from "./config/db.js";
import authRoutes from "./routes/auth.js";
import messageRoutes from "./routes/messageRoutes.js";
import userRoutes from "./routes/userRoutes.js"; // ADD THIS
import uploadRoutes from "./routes/upload.js"; // ADD THIS
import { createServer } from "http";
import { Server } from "socket.io";
import cors from "cors";
import { setupSocket } from "./controller/socketController.js";
import path from "path";
import { fileURLToPath } from "url";

// Get __dirname equivalent in ES modules
const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();

// Middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(cors({
  origin: "*",
  methods: ["GET", "POST", "PUT", "DELETE"],
  allowedHeaders: ["Content-Type", "Authorization"]
}));

// Serve static files (uploads directory)
app.use('/uploads', express.static(path.join(__dirname, 'uploads')));

// Connect to database
connectDB();

app.get("/",(req,res)=>res.send("aldkf"));

// Routes
app.use("/api/auth", authRoutes);
app.use("/api/messages", messageRoutes);
app.use("/api/users", userRoutes); // ADD THIS
app.use("/api/upload", uploadRoutes); // ADD THIS

// Test routes
app.get("/api/test", (req, res) => {
  res.json({ message: "Server is working!", timestamp: new Date().toISOString() });
});

app.get("/api/test-db", async (req, res) => {
  try {
    const User = (await import("./models/User.js")).default;
    const count = await User.countDocuments();
    res.json({ 
      dbStatus: "Connected", 
      userCount: count,
      timestamp: new Date().toISOString() 
    });
  } catch (err) {
    res.status(500).json({ error: "DB connection failed", details: err.message });
  }
});

// Health check
app.get("/health", (req, res) => {
  res.json({ status: "OK", timestamp: new Date().toISOString() });
});

// Create HTTP server and Socket.IO
const server = createServer(app);
const io = new Server(server, {
  cors: { 
    origin: "*", 
    methods: ["GET", "POST"],
    credentials: true
  },
  pingTimeout: 60000,
  pingInterval: 25000
});

// Socket.IO connection
io.on("connection", (socket) => {
  console.log("New socket connection:", socket.id);
  setupSocket(socket, io);
});

// Error handling middleware
app.use((err, req, res, next) => {
  console.error("Server error:", err);
  res.status(500).json({ error: "Something went wrong!", details: err.message });
});

// 404 handler
app.use((req, res) => {
  res.status(404).json({ error: "Route not found", path: req.path });
});

const PORT = 7772;
server.listen(PORT, () => {
  // console.log(`========================================`);
  console.log(`Server running on http://localhost:${PORT}`);
  console.log(`WebSocket running on ws://localhost:${PORT}`);
  // console.log(`========================================`);
  // console.log(`Available endpoints:`);
  // console.log(`- http://localhost:${PORT}/api/test`);
  // console.log(`- http://localhost:${PORT}/api/test-db`);
  // console.log(`- http://localhost:${PORT}/api/auth/register`);
  // console.log(`- http://localhost:${PORT}/api/auth/login`);
  // console.log(`- http://localhost:${PORT}/api/messages/global`);
  // console.log(`- http://localhost:${PORT}/api/users/profile/:username`);
  // console.log(`- http://localhost:${PORT}/api/upload`);
  // console.log(`========================================`);
});