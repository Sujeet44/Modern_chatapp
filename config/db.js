// config/db.js
import mongoose from "mongoose";

const MONGO_URL = "mongodb+srv://chatapp2:chatapp@cluster0.nsrce3a.mongodb.net/";

export async function connectDB() {
  try {
    await mongoose.connect(MONGO_URL);
    console.log("MongoDB Connected Successfully");
  } catch (error) {
    console.error("MongoDB Connection Error:", error.message);
    process.exit(1); 
  }
}
