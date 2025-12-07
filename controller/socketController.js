import Message from "../models/Message.js";
import User from "../models/User.js";

let onlineUsers = {}; // { username: socketId }
let groups = {}; // { groupName: { owner, members: [], createdAt } }
let userNotifications = {}; // { username: { private: {}, groups: {} } }

export const setupSocket = (socket, io) => {
  const { username } = socket.handshake.auth;
  socket.username = username || socket.id;

  // Store socket connection
  onlineUsers[socket.username] = socket.id;
  console.log(`${socket.username} connected (socket: ${socket.id})`);

  // Initialize notifications for user
  if (!userNotifications[socket.username]) {
    userNotifications[socket.username] = {
      private: {}, // { fromUser: count }
      groups: {}, // { groupName: count }
      global: 0,
    };
  }

  // FIXED: Only send groups and notifications, NOT userList
  sendInitialData(socket);

  // FIXED: Broadcast to ALL OTHER users, not including the new one
  broadcastUserListToOthers(socket, io);

  // Helper functions
  function groupsForUser(user) {
    return Object.keys(groups).filter((g) => groups[g].members.includes(user));
  }

  function broadcastUserListToOthers(socket, ioInstance) {
    const userList = Object.keys(onlineUsers);
    console.log("Online users:", userList);

    // Send to all OTHER users
    socket.broadcast.emit("userList", userList);

    // Send to the new user separately (just once)
    socket.emit("userList", userList);
  }

  // FIXED: Removed userList emission
  async function sendInitialData(socket) {
    // Send user's groups
    socket.emit("groupList", groupsForUser(socket.username));

    // Send notifications
    socket.emit("notifications", userNotifications[socket.username]);

    // REMOVED: No userList here anymore
    // socket.emit("userList", Object.keys(onlineUsers));
  }

  // ========== FILE UPLOAD HANDLING ==========

  socket.on("uploadFile", async ({ fileData, room, roomType, receiver }) => {
    try {
      console.log(`File upload from ${socket.username}:`, fileData.name);

      const timestamp = new Date().toISOString();
      const newMessage = new Message({
        sender: socket.username,
        receiver: receiver || room,
        text: `📎 ${fileData.name}`,
        room: room,
        isGroup: roomType === "group",
        hasAttachment: true,
        files: [fileData],
        timestamp,
        readBy: [{ username: socket.username, readAt: timestamp }],
      });

      await newMessage.save();

      // Emit to room
      if (roomType === "private") {
        io.to(room).emit("privateMessage", {
          from: socket.username,
          message: `📎 ${fileData.name}`,
          timestamp,
          files: [fileData],
        });

        // Update notification for receiver
        if (userNotifications[receiver]) {
          userNotifications[receiver].private[socket.username] =
            (userNotifications[receiver].private[socket.username] || 0) + 1;

          const receiverSocketId = onlineUsers[receiver];
          if (receiverSocketId) {
            io.sockets.sockets
              .get(receiverSocketId)
              ?.emit("notifications", userNotifications[receiver]);
          }
        }
      } else if (roomType === "group") {
        io.to(room).emit("groupMessage", {
          from: socket.username,
          message: `📎 ${fileData.name}`,
          timestamp,
          files: [fileData],
        });

        // Update notifications for other members
        groups[room]?.members.forEach((member) => {
          if (member !== socket.username && userNotifications[member]) {
            userNotifications[member].groups[room] =
              (userNotifications[member].groups[room] || 0) + 1;

            const memberSocketId = onlineUsers[member];
            if (memberSocketId) {
              io.sockets.sockets
                .get(memberSocketId)
                ?.emit("notifications", userNotifications[member]);
            }
          }
        });
      }
    } catch (err) {
      console.error("Error saving file message:", err);
      socket.emit("error", { message: "Failed to send file" });
    }
  });

  // ========== PROFILE HANDLERS ==========

  socket.on("getUserProfile", async ({ username }, callback) => {
    try {
      const user = await User.findOne({ name: username }).select("-password");
      if (!user) {
        return callback({ error: "User not found" });
      }

      // Check if user is online
      const isOnline = onlineUsers[username] !== undefined;
      const userData = user.toObject();
      userData.isOnline = isOnline;
      userData.lastSeen = isOnline ? new Date() : user.profile.lastSeen;

      callback(userData);
    } catch (err) {
      console.error("Error fetching profile:", err);
      callback({ error: "Failed to load profile" });
    }
  });

  socket.on("updateProfile", async ({ profileData }, callback) => {
    try {
      const user = await User.findOne({ name: socket.username });
      if (!user) {
        return callback({ error: "User not found" });
      }

      // Update profile fields
      if (profileData.avatar !== undefined) {
        user.profile.avatar = profileData.avatar;
      }
      if (profileData.bio !== undefined) {
        user.profile.bio = profileData.bio;
      }
      if (profileData.status !== undefined) {
        user.profile.status = profileData.status;
      }

      await user.save();

      // Update user's own socket
      socket.emit("profileUpdated", {
        message: "Profile updated successfully",
        profile: user.profile,
      });

      callback({ success: true, profile: user.profile });
    } catch (err) {
      console.error("Error updating profile:", err);
      callback({ error: "Failed to update profile" });
    }
  });

  // ========== GROUP FUNCTIONS (UPDATED FOR FILES) ==========

  socket.on("createGroup", async ({ groupName, members }) => {
    try {
      console.log(
        `Creating group: ${groupName} by ${socket.username} with members:`,
        members
      );

      if (!groupName || !members || !Array.isArray(members)) {
        socket.emit("error", {
          message: "Group name and members are required",
        });
        return;
      }

      if (groups[groupName]) {
        socket.emit("error", { message: "Group already exists" });
        return;
      }

      const allMembers = [...new Set([socket.username, ...members])];

      groups[groupName] = {
        owner: socket.username,
        members: allMembers,
        createdAt: new Date().toISOString(),
      };

      console.log(
        `Group created: ${groupName} with ${allMembers.length} members`
      );

      allMembers.forEach((member) => {
        if (!userNotifications[member]) {
          userNotifications[member] = {
            private: {},
            groups: {},
            global: 0,
          };
        }
        userNotifications[member].groups[groupName] = 0;
      });

      allMembers.forEach((member) => {
        const memberSocketId = onlineUsers[member];
        if (memberSocketId) {
          io.sockets.sockets.get(memberSocketId)?.join(groupName);
          io.sockets.sockets
            .get(memberSocketId)
            ?.emit("groupList", groupsForUser(member));
        }
      });

      socket.join(groupName);

      socket.emit("groupCreated", {
        groupName,
        members: allMembers,
        owner: socket.username,
        timestamp: new Date().toISOString(),
      });

      const timestamp = new Date().toISOString();
      const welcomeMessage = `Group "${groupName}" was created by ${
        socket.username
      }. Members: ${allMembers.join(", ")}`;

      io.to(groupName).emit("groupMessage", {
        from: "System",
        message: welcomeMessage,
        timestamp,
        isSystem: true,
      });

      const systemMsg = new Message({
        sender: "System",
        receiver: groupName,
        text: welcomeMessage,
        room: groupName,
        isGroup: true,
        isSystem: true,
        timestamp,
      });
      await systemMsg.save();

      allMembers.forEach((member) => {
        const memberSocketId = onlineUsers[member];
        if (memberSocketId) {
          io.sockets.sockets
            .get(memberSocketId)
            ?.emit("groupList", groupsForUser(member));
        }
      });
    } catch (err) {
      console.error("Error creating group:", err);
      socket.emit("error", { message: "Failed to create group" });
    }
  });

  socket.on("joinGroup", async ({ groupName }) => {
    try {
      console.log(`${socket.username} joining group: ${groupName}`);

      if (!groups[groupName]) {
        socket.emit("error", { message: "Group not found" });
        return;
      }

      if (!groups[groupName].members.includes(socket.username)) {
        groups[groupName].members.push(socket.username);

        if (!userNotifications[socket.username].groups[groupName]) {
          userNotifications[socket.username].groups[groupName] = 0;
        }
      }

      socket.join(groupName);

      socket.emit("groupList", groupsForUser(socket.username));

      const messages = await Message.find({ room: groupName }).sort({
        timestamp: 1,
      });
      socket.emit("loadMessages", messages);

      socket.emit("groupInfo", {
        groupName,
        owner: groups[groupName].owner,
        members: groups[groupName].members,
        createdAt: groups[groupName].createdAt,
        isOwner: groups[groupName].owner === socket.username,
      });

      await markGroupMessagesAsRead(socket.username, groupName);

      userNotifications[socket.username].groups[groupName] = 0;
      socket.emit("notifications", userNotifications[socket.username]);
    } catch (err) {
      console.error("Error joining group:", err);
      socket.emit("error", { message: "Failed to join group" });
    }
  });

  // UPDATED: groupMessage handler to accept files
  socket.on("groupMessage", async ({ groupName, message, files }) => {
    try {
      if (!groups[groupName]) {
        socket.emit("error", { message: "Group not found" });
        return;
      }

      if ((!message || message.trim() === "") && (!files || files.length === 0))
        return;

      if (!groups[groupName].members.includes(socket.username)) {
        socket.emit("error", { message: "You are not a member of this group" });
        return;
      }

      const timestamp = new Date().toISOString();
      const trimmedMessage = message ? message.trim() : "";

      const newMessage = new Message({
        sender: socket.username,
        receiver: groupName,
        text: trimmedMessage,
        room: groupName,
        isGroup: true,
        timestamp,
        files: files || [],
        hasAttachment: files && files.length > 0,
        readBy: [{ username: socket.username, readAt: timestamp }],
      });
      await newMessage.save();

      io.to(groupName).emit("groupMessage", {
        from: socket.username,
        message: trimmedMessage,
        timestamp,
        files: files || [],
      });

      groups[groupName].members.forEach((member) => {
        if (member !== socket.username) {
          if (userNotifications[member]) {
            userNotifications[member].groups[groupName] =
              (userNotifications[member].groups[groupName] || 0) + 1;

            const memberSocketId = onlineUsers[member];
            if (memberSocketId) {
              io.sockets.sockets
                .get(memberSocketId)
                ?.emit("notifications", userNotifications[member]);
            }
          }
        }
      });
    } catch (err) {
      console.error("Error sending group message:", err);
      socket.emit("error", { message: "Failed to send message" });
    }
  });

  async function markGroupMessagesAsRead(username, groupName) {
    try {
      const unreadMessages = await Message.find({
        room: groupName,
        isGroup: true,
        sender: { $ne: username },
        "readBy.username": { $ne: username },
      });

      for (const msg of unreadMessages) {
        msg.readBy.push({ username, readAt: new Date() });
        await msg.save();
      }
    } catch (err) {
      console.error("Error marking group messages as read:", err);
    }
  }

  // ========== PRIVATE CHAT FUNCTIONS (UPDATED FOR FILES) ==========

  socket.on("joinRoom", async ({ selectedUser }) => {
    try {
      if (!selectedUser) return;
      const room = [socket.username, selectedUser].sort().join("_");
      socket.join(room);

      const messages = await Message.find({ room }).sort({ timestamp: 1 });
      socket.emit("loadMessages", messages);

      await markPrivateMessagesAsRead(socket.username, selectedUser);

      if (userNotifications[socket.username].private[selectedUser]) {
        userNotifications[socket.username].private[selectedUser] = 0;
        socket.emit("notifications", userNotifications[socket.username]);
      }
    } catch (err) {
      console.error("Error loading private messages:", err);
    }
  });

  // UPDATED: privateMessage handler to accept files
  socket.on("privateMessage", async ({ toUser, message, files }) => {
    try {
      if (!toUser || (!message && (!files || files.length === 0))) return;

      const room = [socket.username, toUser].sort().join("_");
      const timestamp = new Date().toISOString();
      const trimmedMessage = message ? message.trim() : "";

      socket.join(room);

      const newMessage = new Message({
        sender: socket.username,
        receiver: toUser,
        text: trimmedMessage,
        room,
        timestamp,
        files: files || [],
        hasAttachment: files && files.length > 0,
        readBy: [{ username: socket.username, readAt: timestamp }],
      });
      await newMessage.save();

      io.to(room).emit("privateMessage", {
        from: socket.username,
        message: trimmedMessage,
        timestamp,
        files: files || [],
      });

      if (userNotifications[toUser]) {
        userNotifications[toUser].private[socket.username] =
          (userNotifications[toUser].private[socket.username] || 0) + 1;

        const receiverSocketId = onlineUsers[toUser];
        if (receiverSocketId) {
          io.sockets.sockets
            .get(receiverSocketId)
            ?.emit("notifications", userNotifications[toUser]);
        }
      }
    } catch (err) {
      console.error("Error sending private message:", err);
    }
  });

  async function markPrivateMessagesAsRead(username, fromUser) {
    try {
      const room = [username, fromUser].sort().join("_");
      const unreadMessages = await Message.find({
        room,
        sender: fromUser,
        "readBy.username": { $ne: username },
      });

      for (const msg of unreadMessages) {
        msg.readBy.push({ username, readAt: new Date() });
        await msg.save();
      }
    } catch (err) {
      console.error("Error marking private messages as read:", err);
    }
  }

  // ========== GLOBAL CHAT FUNCTIONS ==========

  socket.on("joinGlobal", () => {
    socket.join("global_room");

    userNotifications[socket.username].global = 0;
    socket.emit("notifications", userNotifications[socket.username]);
  });

  socket.on("publicMessage", async (message) => {
    try {
      const from = socket.username;
      const timestamp = new Date().toISOString();
      const trimmedMessage = message.trim();

      if (trimmedMessage === "") return;

      await Message.create({
        sender: from,
        text: trimmedMessage,
        room: "global_room",
        receiver: "ALL",
        isGlobal: true,
        timestamp,
      });

      io.to("global_room").emit("publicMessage", {
        from,
        message: trimmedMessage,
        timestamp,
      });

      Object.keys(onlineUsers).forEach((user) => {
        if (user !== from) {
          const userSocketId = onlineUsers[user];
          if (userSocketId) {
            const userSocket = io.sockets.sockets.get(userSocketId);
            if (!userSocket?.rooms.has("global_room")) {
              userNotifications[user].global =
                (userNotifications[user].global || 0) + 1;
              userSocket?.emit("notifications", userNotifications[user]);
            }
          }
        }
      });
    } catch (err) {
      console.error("Error sending public message:", err);
    }
  });

  // ========== TYPING INDICATORS ==========

  socket.on("typing", ({ toUser, roomType, groupName }) => {
    if (roomType === "private" && toUser) {
      const room = [socket.username, toUser].sort().join("_");
      socket
        .to(room)
        .emit("typing", { from: socket.username, roomType: "private" });
    } else if (roomType === "group" && groupName) {
      socket.to(groupName).emit("typing", {
        from: socket.username,
        roomType: "group",
        groupName,
      });
    }
  });

  socket.on("stopTyping", ({ toUser, roomType, groupName }) => {
    if (roomType === "private" && toUser) {
      const room = [socket.username, toUser].sort().join("_");
      socket
        .to(room)
        .emit("stopTyping", { from: socket.username, roomType: "private" });
    } else if (roomType === "group" && groupName) {
      socket.to(groupName).emit("stopTyping", {
        from: socket.username,
        roomType: "group",
        groupName,
      });
    }
  });

  // ========== NOTIFICATION FUNCTIONS ==========

  socket.on("markAsRead", ({ type, target }) => {
    try {
      if (
        type === "private" &&
        userNotifications[socket.username].private[target]
      ) {
        userNotifications[socket.username].private[target] = 0;
      } else if (
        type === "group" &&
        userNotifications[socket.username].groups[target]
      ) {
        userNotifications[socket.username].groups[target] = 0;
      } else if (type === "global") {
        userNotifications[socket.username].global = 0;
      }

      socket.emit("notifications", userNotifications[socket.username]);
    } catch (err) {
      console.error("Error marking as read:", err);
    }
  });

  // ========== DISCONNECT ==========
  socket.on("disconnect", () => {
    console.log(`${socket.username} disconnected`);

    delete onlineUsers[socket.username];

    // FIXED: Only broadcast to remaining users
    const userList = Object.keys(onlineUsers);
    io.emit("userList", userList);
  });
};
