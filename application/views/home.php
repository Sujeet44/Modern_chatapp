<!DOCTYPE html>
<html>
<head>
  <title>ChatApp Home</title>
  <!-- CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- JavaScript Libraries -->
  <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
</head>

<body>
  <!-- ==================== NAVBAR ==================== -->
  <div class="navbar">
    <div class="logo">
      <i class="fas fa-comments"></i>
      <span>ChatApp</span>
    </div>
    <ul>
      <li>
        <a href="#" id="openGlobal">
          <i class="fas fa-globe"></i>
          <span>Global Chat</span>
        </a>
        <span id="globalNotification" class="notification-badge" style="display: none;">0</span>
      </li>
      <li>
        <a href="#" id="openRecentChats">
          <i class="fas fa-clock"></i>
          <span>Recent Chats</span>
        </a>
      </li>
      <li class="user-info" id="userProfileBtn" style="cursor: pointer;">
        <img id="navbarUserAvatar" src="https://cdn-icons-png.flaticon.com/256/149/149071.png" alt="dummy">
        <span><?= htmlspecialchars($this->session->userdata('username')) ?></span>
      </li>    
      <li>
        <a href="<?= site_url('auth/logout') ?>">
          <i class="fas fa-sign-out-alt"></i>
          <span>Logout</span>
        </a>
      </li>
    </ul>
  </div>

  <!-- ==================== TOAST NOTIFICATION ==================== -->
  <?php
    $success = $this->session->flashdata('success');
    $error   = $this->session->flashdata('error');
  ?>
  <?php if (!empty($success) || !empty($error)): ?>
    <div id="toast" class="<?= !empty($error) ? 'error' : '' ?>">
      <i class="<?= !empty($error) ? 'fas fa-times-circle' : 'fas fa-check-circle' ?>"></i>
      <?= htmlspecialchars(!empty($error) ? $error : $success); ?>
    </div>
  <?php endif; ?>

  <!-- ==================== MAIN CHAT CONTAINER ==================== -->
  <div class="chat-container">
    <!-- Sidebar: Online Users -->
     <div class="group-panel " style="display: flex ; justify-content:space-between;">
    <div class="" id="userList" style="overflow-y: auto;">
      <h3><i class="fas fa-users"></i> Online Users</h3>
      <div class="empty-state" id="userListEmpty">
        <i class="fas fa-spinner fa-spin"></i>
        <div>Loading users...</div>
      </div>
      <div id="userListContent" style="display: none;"></div>
    </div>

    <div  style="overflow-y: auto;">
      <h3><i class="fas fa-user-group"></i> Your Groups</h3>
      <div class="group-actions">
        <button id="createGroupBtn">
          <i class="fas fa-plus-circle"></i>
          <span>Create New Group</span>
        </button>
      </div>
      <div id="groupList" style="flex: 1; overflow-y: auto;"></div>
      <div class="group-manage" id="groupManage" style="display:none;">
        <button id="addMemberBtn">
          <i class="fas fa-user-plus"></i>
          <span>Add Member</span>
        </button>
        <button id="removeMemberBtn">
          <i class="fas fa-user-minus"></i>
          <span>Remove</span>
        </button>
        <button id="deleteGroupBtn">
          <i class="fas fa-trash-alt"></i>
          <span>Delete</span>
        </button>
      </div>
    </div>
  </div>

    <!-- Sidebar: Groups -->
    <!-- <div class="group-panel">
      <h3><i class="fas fa-user-group"></i> Your Groups</h3>
      <div class="group-actions">
        <button id="createGroupBtn">
          <i class="fas fa-plus-circle"></i>
          <span>Create New Group</span>
        </button>
      </div>
      <div id="groupList" style="flex: 1; overflow-y: auto;"></div>
      <div class="group-manage" id="groupManage" style="display:none;">
        <button id="addMemberBtn">
          <i class="fas fa-user-plus"></i>
          <span>Add Member</span>
        </button>
        <button id="removeMemberBtn">
          <i class="fas fa-user-minus"></i>
          <span>Remove</span>
        </button>
        <button id="deleteGroupBtn">
          <i class="fas fa-trash-alt"></i>
          <span>Delete</span>
        </button>
      </div>
    </div> -->

    <!-- Main Chat Area -->
    <div class="chat-box">
      <!-- Chat Header -->
      <div id="chatHeader" class="chat-header">
        <img id="chatHeaderAvatar" src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="chat-header-img" alt="Profile">
        <div class="chat-header-info">
          <div class="chat-header-title">
            <span id="chatTitle">Select a user or group to chat</span>
          </div>
          <div id="chatSubtitle" class="chat-header-status" style="display: none;">
            <span class="status-indicator status-offline" id="statusIndicator"></span>
            <span id="statusText">Offline</span>
          </div>
          <div id="groupInfo" class="group-info" style="display: none;">
            <span class="group-member-count" id="memberCount">0 members</span>
            <span class="group-owner-badge" id="ownerBadge" style="display: none;">Admin</span>
          </div>
        </div>
      </div>
      
      <!-- Typing Indicator -->
      <div id="typingStatus"></div>
      
      <!-- Messages Container -->
      <div id="chat">
        <div class="empty-state">
          <i class="fas fa-comment-dots"></i>
          <div>Select a conversation to start chatting</div>
        </div>
      </div>
      
      <!-- File Preview -->
      <div id="filePreview" class="file-preview" style="display: none;">
        <div class="file-preview-header">
          <span>Attached Files</span>
          <button id="removeAllAttachments" class="remove-attachment-btn">
            <i class="fas fa-times"></i> Clear All
          </button>
        </div>
        <div id="filePreviewContent" class="file-preview-content"></div>
      </div>
      
      <!-- Message Input -->
      <div class="input-area">
        <button id="attachFileBtn" class="attach-btn" title="Attach file" disabled>
          <i class="fas fa-paperclip"></i>
        </button>
        <input id="message" type="text" placeholder="Type a message..." disabled>
        <button id="send" disabled>
          <i class="fas fa-paper-plane"></i>
          <span>Send</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== HIDDEN ELEMENTS ==================== -->
  <input type="file" id="fileInput" style="display: none;" multiple>

  <!-- ==================== MODALS ==================== -->
  
  <!-- Create Group Modal -->
  <div id="createGroupModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-user-group"></i> Create New Group</h3>
        <button class="close-modal" id="closeModalBtn">&times;</button>
      </div>
      <div class="form-group">
        <label for="newGroupName">Group Name</label>
        <input type="text" id="newGroupName" placeholder="Enter group name">
      </div>
      <div class="form-group">
        <label>Select Members</label>
        <input type="text" id="searchMember" placeholder="Search users...">
        <div id="availableMembers" class="available-members">
          <div class="empty-state">
            <i class="fas fa-users"></i>
            <div>Loading online users...</div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label>Selected Members</label>
        <div id="selectedMembers" class="selected-members">
          <div class="empty-state">
            <i class="fas fa-user-plus"></i>
            <div>No members selected yet</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="cancelCreateGroup" class="modal-btn modal-btn-secondary">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button id="confirmCreateGroup" class="modal-btn modal-btn-primary" disabled>
          <i class="fas fa-check"></i> Create Group
        </button>
      </div>
    </div>
  </div>

  <!-- Add Member Modal -->
  <div id="addMemberModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-user-plus"></i> Add Member</h3>
        <button class="close-modal" id="closeAddModalBtn">&times;</button>
      </div>
      <div class="form-group">
        <p style="color: var(--text-medium); margin-bottom: 16px;">
          Select a user to add to the group:
        </p>
        <input type="text" id="searchUserToAdd" placeholder="Search users...">
        <div id="availableUsersToAdd" class="available-members">
          <div class="empty-state">
            <i class="fas fa-users"></i>
            <div>Loading available users...</div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label>Selected Member</label>
        <div id="selectedUserToAdd" class="selected-members">
          <div class="empty-state">
            <i class="fas fa-user-plus"></i>
            <div>No user selected</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="cancelAddMember" class="modal-btn modal-btn-secondary">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button id="confirmAddMember" class="modal-btn modal-btn-primary" disabled>
          <i class="fas fa-user-plus"></i> Add Member
        </button>
      </div>
    </div>
  </div>

  <!-- Remove Member Modal -->
  <div id="removeMemberModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-user-minus"></i> Remove Member</h3>
        <button class="close-modal" id="closeRemoveModalBtn">&times;</button>
      </div>
      <div class="form-group">
        <p style="color: var(--text-medium); margin-bottom: 16px;">
          Select a member to remove from the group:
        </p>
        <div id="groupMembersList" class="available-members">
          <div class="empty-state">
            <i class="fas fa-spinner fa-spin"></i>
            <div>Loading group members...</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="cancelRemoveMember" class="modal-btn modal-btn-secondary">
          <i class="fas fa-times"></i> Cancel
        </button>
        <button id="confirmRemoveMember" class="modal-btn modal-btn-primary" disabled>
          <i class="fas fa-user-minus"></i> Remove Member
        </button>
      </div>
    </div>
  </div>

  <!-- Profile Modal -->
  <div id="profileModal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
      <div class="modal-header">
        <h3><i class="fas fa-user"></i> <span id="profileModalTitle">My Profile</span></h3>
        <button class="close-modal" id="closeProfileModalBtn">&times;</button>
      </div>
      <div class="profile-content">
        <div class="profile-header" style="text-align: center; margin-bottom: 20px;">
          <div class="profile-avatar-container" style="position: relative; display: inline-block;">
            <img id="profileAvatar" src="https://cdn-icons-png.flaticon.com/512/149/149071.png" 
                 alt="Profile" style="width: 120px; height: 120px; border-radius: 50%; border: 4px solid var(--primary-color); object-fit: cover;">
            <div id="profileAvatarOverlay" style="display: none; position: absolute; top: 0; left: 0; right: 0; bottom: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; cursor: pointer;">
              <!-- <i class="fas fa-camera"></i> Change -->
            </div>
          </div>
          <h2 id="profileUsername" style="margin: 15px 0 5px 0; color: var(--text-dark);">Username</h2>
          <div id="profileStatus" style="color: var(--primary-color); font-size: 14px; margin-bottom: 10px;">Available</div>
          <div id="profileOnlineStatus" style="font-size: 12px; color: var(--text-light);">
            <i class="fas fa-circle" style="font-size: 10px; color: var(--text-light);"></i> Offline
          </div>
        </div>
        
        <!-- Bio Section -->
        <div class="profile-section" style="margin-bottom: 20px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <h4 style="color: var(--text-medium); display: flex; align-items: center; gap: 8px;">
              <i class="fas fa-quote-left"></i> Bio
            </h4>
            <button id="editBioBtn" style="display: none; background: none; border: none; color: var(--primary-color); cursor: pointer; font-size: 14px;">
              <i class="fas fa-edit"></i> Edit
            </button>
          </div>
          <div id="profileBioDisplay" style="background: var(--bg-light); padding: 15px; border-radius: 10px; color: var(--text-dark); min-height: 60px;">
            Loading bio...
          </div>
          <div id="profileBioEdit" style="display: none;">
            <textarea id="profileBioInput" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 10px; min-height: 100px; resize: vertical;" 
                      placeholder="Tell us something about yourself..."></textarea>
            <div style="display: flex; gap: 10px; margin-top: 10px;">
              <button id="saveBioBtn" style="padding: 8px 16px; background: var(--primary-color); color: white; border: none; border-radius: 6px; cursor: pointer;">Save</button>
              <button id="cancelBioBtn" style="padding: 8px 16px; background: var(--bg-light); color: var(--text-medium); border: 1px solid var(--border-color); border-radius: 6px; cursor: pointer;">Cancel</button>
            </div>
          </div>
        </div>
        
        <!-- Avatar Update Section -->
        <div id="updateProfileSection" style="margin-bottom: 20px; display: none;">
          <h4 style="margin-bottom: 15px; color: var(--text-medium); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-image"></i> Update Profile Picture
          </h4>
          <p style="font-size: 14px; color: var(--text-medium); margin-bottom: 10px;">Or enter a custom image URL:</p>
          <div style="display: flex; gap: 10px; align-items: center;">
            <input type="text" id="profileAvatarUrl" placeholder="https://example.com/photo.jpg" style="flex: 1; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px;">
            <button id="updateAvatarBtn" style="padding: 10px 15px; background: var(--primary-color); color: white; border: none; border-radius: 6px; cursor: pointer;">
              <i class="fas fa-upload"></i> Update
            </button>
          </div>
          <p style="font-size: 12px; color: var(--text-light); margin-top: 8px;">
            Enter a valid image URL (jpg, png, gif)
          </p>
        </div>
        
        <!-- Account Info -->
        <div class="profile-section" style="background: var(--bg-light); padding: 15px; border-radius: 10px;">
          <h4 style="margin-bottom: 15px; color: var(--text-medium); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-info-circle"></i> Account Information
          </h4>
          <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: var(--text-light);">Email:</span>
            <span id="profileEmail" style="font-weight: 500; color: var(--text-dark);">Loading...</span>
          </div>
          <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: var(--text-light);">Joined:</span>
            <span id="profileJoinedAt" style="font-weight: 500; color: var(--text-dark);">Loading...</span>
          </div>
          <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: var(--text-light);">Last Seen:</span>
            <span id="profileLastSeen" style="font-weight: 500; color: var(--text-dark);">Loading...</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Chats Modal -->
  <div id="recentChatsModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
      <div class="modal-header">
        <h3><i class="fas fa-clock"></i> Recent Chats</h3>
        <button class="close-modal" id="closeRecentModalBtn">&times;</button>
      </div>
      <div style="margin-bottom: 20px;">
        <input type="text" id="searchRecentChats" placeholder="Search recent chats..." style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 12px; font-size: 14px;">
      </div>
      <div id="recentChatsList" style="max-height: 400px; overflow-y: auto;">
        <div class="empty-state">
          <i class="fas fa-spinner fa-spin"></i>
          <div>Loading recent chats...</div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="closeRecentChats" class="modal-btn modal-btn-secondary">
          <i class="fas fa-times"></i> Close
        </button>
      </div>
    </div>
  </div>

  <!-- File Preview Modal -->
  <div id="filePreviewModal" class="modal">
    <div class="modal-content" style="max-width: 800px; max-height: 80vh;">
      <div class="modal-header">
        <h3><i class="fas fa-file"></i> File Preview</h3>
        <button class="close-modal" id="closeFilePreviewBtn">&times;</button>
      </div>
      <div id="filePreviewModalContent" class="modal-body" style="text-align: center; padding: 20px;"></div>
      <div class="modal-footer">
        <a id="downloadFileBtn" class="modal-btn modal-btn-primary" style="text-decoration: none;">
          <i class="fas fa-download"></i> Download
        </a>
        <button id="closePreviewBtn" class="modal-btn modal-btn-secondary">
          <i class="fas fa-times"></i> Close
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== JAVASCRIPT ==================== -->
  <script>
    // ==================== CONFIGURATION & INITIALIZATION ====================
    const loggedInUser = "<?= htmlspecialchars($this->session->userdata('username')) ?>";
    const socket = io("http://localhost:7772", { 
      auth: { username: loggedInUser },
      transports: ['websocket', 'polling']
    });

    // Global State Variables
    let selectedUser = null;
    let currentRoom = null;
    let currentRoomType = null;
    let typingTimeout = null;
    let onlineUsers = [];
    let selectedGroupMembers = new Set();
    let notifications = { private: {}, groups: {}, global: 0 };
    let selectedFiles = [];
    let recentChats = [];
    let currentGroupMembers = [];
    let selectedMemberToRemove = null;
    let selectedUserToAdd = null;
    
    // Track user list rendering to prevent duplicates
    let userListRendered = false;
    let userListElements = new Map(); // Track rendered user elements by username

    // Constants
    const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10MB
    const ALLOWED_FILE_TYPES = [
      'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp',
      'application/pdf', 'application/msword',
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
      'text/plain', 'application/zip', 'application/x-rar-compressed', 'application/x-7z-compressed'
    ];

    // ==================== DOM CONTENT LOADED ====================
    document.addEventListener('DOMContentLoaded', () => {
      console.log('ChatApp initialized for:', loggedInUser);
      
      // Initialize everything in sequence
      initializeAutoHideToast();
      updateInputState();
      initializeFileHandlers();
      loadUserAvatar();
      loadRecentChats();
      initializeGroupModals();
      initializeEventListeners();
      addCustomCSS();
    });

    // ==================== HELPER FUNCTIONS ====================

    // Initialize auto-hide toast
    function initializeAutoHideToast() {
      const toast = document.getElementById("toast");
      if (toast) {
        setTimeout(() => { 
          toast.style.display = "none"; 
        }, 3000);
      }
    }

    // Show toast notification
    function showToast(message, isError = false) {
      let t = document.getElementById("toast");
      if (!t) {
        t = document.createElement("div");
        t.id = "toast";
        document.body.appendChild(t);
      }
      
      t.className = isError ? "error" : "";
      t.innerHTML = `<i class="${isError ? 'fas fa-times-circle' : 'fas fa-check-circle'}"></i> ${message}`;
      t.style.display = "flex";
      t.style.animation = "slidein 0.5s, fadeout 0.5s 2.5s";
      
      setTimeout(() => { 
        t.style.display = "none"; 
      }, 3000);
    }

    // Format time
    function formatTime(timestamp) {
      if (!timestamp) return '';
      const date = new Date(timestamp);
      return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Format file size
    function formatFileSize(bytes) {
      if (bytes === 0) return '0 Bytes';
      const k = 1024;
      const sizes = ['Bytes', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Update input state based on current selection
    function updateInputState() {
      const messageInput = document.getElementById('message');
      const sendButton = document.getElementById('send');
      const attachBtn = document.getElementById('attachFileBtn');
      
      if (currentRoomType && (selectedUser || currentRoom)) {
        messageInput.disabled = false;
        messageInput.placeholder = "Type a message...";
        sendButton.disabled = false;
        attachBtn.disabled = false;
      } else {
        messageInput.disabled = true;
        messageInput.placeholder = "Select a conversation to start chatting";
        sendButton.disabled = true;
        attachBtn.disabled = true;
      }
    }

    // ==================== USER AVATAR ====================

    // Load user avatar for navbar
    async function loadUserAvatar() {
      try {
        const response = await fetch(`http://localhost:7772/api/users/profile/${loggedInUser}`);
        if (response.ok) {
          const user = await response.json();
          if (user.profile?.avatar) {
            const navbarAvatar = document.getElementById('navbarUserAvatar');
            if (navbarAvatar) {
              navbarAvatar.src = user.profile.avatar;
            }
          }
        }
      } catch (err) {
        console.error('Error loading user avatar:', err);
      }
    }

    // Load user profile for chat header
    async function loadUserProfileForChat(username) {
      try {
        const response = await fetch(`http://localhost:7772/api/users/profile/${username}`);
        if (response.ok) {
          const user = await response.json();
          if (user.profile?.avatar) {
            document.getElementById('chatHeaderAvatar').src = user.profile.avatar;
          }
        }
      } catch (err) {
        console.error('Error loading user profile for chat:', err);
      }
    }

    // ==================== FILE HANDLING ====================

    // Initialize file handlers
    function initializeFileHandlers() {
      const fileInput = document.getElementById('fileInput');
      const attachBtn = document.getElementById('attachFileBtn');
      const removeAllBtn = document.getElementById('removeAllAttachments');
      
      attachBtn.addEventListener('click', () => {
        if (!currentRoomType) {
          showToast('Please select a conversation first', true);
          return;
        }
        fileInput.click();
      });
      
      fileInput.addEventListener('change', handleFileSelect);
      removeAllBtn.addEventListener('click', clearAttachments);
    }

    // Handle file selection
    async function handleFileSelect(e) {
      const files = Array.from(e.target.files);
      selectedFiles = [];
      
      // Validate each file
      for (const file of files) {
        if (file.size > MAX_FILE_SIZE) {
          showToast(`File "${file.name}" exceeds 10MB limit`, true);
          continue;
        }
        
        if (!ALLOWED_FILE_TYPES.includes(file.type) && !file.name.match(/\.(zip|rar|7z)$/i)) {
          showToast(`File type not supported: ${file.name}`, true);
          continue;
        }
        
        selectedFiles.push(file);
      }
      
      if (selectedFiles.length === 0) {
        document.getElementById('fileInput').value = '';
        return;
      }
      
      showFilePreview();
      document.getElementById('fileInput').value = '';
    }

    // Show file preview
    function showFilePreview() {
      const previewContainer = document.getElementById('filePreview');
      const previewContent = document.getElementById('filePreviewContent');
      
      previewContent.innerHTML = '';
      
      selectedFiles.forEach((file, index) => {
        const previewItem = document.createElement('div');
        previewItem.className = 'preview-item';
        previewItem.dataset.index = index;
        
        previewItem.innerHTML = `
          <div class="preview-icon">${getFileIcon(file)}</div>
          <div class="preview-info">
            <div class="preview-name">${file.name}</div>
            <div class="preview-size">${formatFileSize(file.size)}</div>
          </div>
          <button class="remove-file-btn" onclick="removeFile(${index})">
            <i class="fas fa-times"></i>
          </button>
        `;
        
        previewItem.addEventListener('click', () => previewFile(file));
        previewContent.appendChild(previewItem);
      });
      
      previewContainer.style.display = 'block';
    }

    // Get file icon based on type
    function getFileIcon(file) {
      if (file.type.startsWith('image/')) {
        return '<i class="fas fa-image"></i>';
      } else if (file.type === 'application/pdf') {
        return '<i class="fas fa-file-pdf"></i>';
      } else if (file.type.includes('word') || file.name.match(/\.(doc|docx)$/i)) {
        return '<i class="fas fa-file-word"></i>';
      } else if (file.type === 'text/plain' || file.name.match(/\.txt$/i)) {
        return '<i class="fas fa-file-alt"></i>';
      } else if (file.type.includes('zip') || file.name.match(/\.(zip|rar|7z)$/i)) {
        return '<i class="fas fa-file-archive"></i>';
      } else {
        return '<i class="fas fa-file"></i>';
      }
    }

    // Upload files to server
    async function uploadFiles() {
      if (selectedFiles.length === 0) return;
      
      const formData = new FormData();
      selectedFiles.forEach(file => {
        formData.append('files[]', file);
      });
      
      try {
        showToast('Uploading files...');
        
        const response = await fetch('http://localhost:7772/api/upload/multiple', {
          method: 'POST',
          body: formData
        });
        
        if (!response.ok) {
          throw new Error('Upload failed');
        }
        
        const result = await response.json();
        
        if (result.success && result.files.length > 0) {
          for (const fileData of result.files) {
            if (currentRoomType === 'private') {
              socket.emit("uploadFile", {
                fileData: fileData,
                room: currentRoom,
                roomType: 'private',
                receiver: selectedUser
              });
            } else if (currentRoomType === 'group') {
              socket.emit("uploadFile", {
                fileData: fileData,
                room: currentRoom,
                roomType: 'group',
                receiver: currentRoom
              });
            } else if (currentRoomType === 'global') {
              socket.emit("publicMessage", `📎 File: ${fileData.name} ${fileData.url}`);
            }
          }
          
          showToast('Files sent successfully!');
          clearAttachments();
        }
      } catch (error) {
        console.error('Upload error:', error);
        showToast('Failed to upload files', true);
      }
    }

    // Remove a specific file
    window.removeFile = function(index) {
      selectedFiles.splice(index, 1);
      if (selectedFiles.length === 0) {
        clearAttachments();
      } else {
        showFilePreview();
      }
    };

    // Clear all attachments
    function clearAttachments() {
      selectedFiles = [];
      document.getElementById('filePreview').style.display = 'none';
      document.getElementById('fileInput').value = '';
    }

    // ==================== MESSAGE HANDLING ====================

    // Send message
    document.getElementById("send").addEventListener("click", sendMessage);
    document.getElementById("message").addEventListener("keypress", (e) => {
      if (e.key === "Enter") sendMessage();
    });

    async function sendMessage() {
      const msgInput = document.getElementById("message");
      const message = msgInput.value.trim();
      
      if (!message && selectedFiles.length === 0) return;

      // Upload files first if any
      if (selectedFiles.length > 0) {
        await uploadFiles();
      }
      
      // Send text message if any
      if (message) {
        if (currentRoomType === 'global') {
          socket.emit("publicMessage", message);
        } else if (currentRoomType === 'private') {
          if (!selectedUser) { 
            showToast("Please select a user to chat with.", true); 
            return; 
          }
          socket.emit("privateMessage", { toUser: selectedUser, message });
        } else if (currentRoomType === 'group') {
          if (!currentRoom) { 
            showToast("Please select a group.", true); 
            return; 
          }
          socket.emit("groupMessage", { groupName: currentRoom, message });
        } else {
          showToast("Select a user or group to send messages.", true);
          return;
        }
      }
      
      msgInput.value = "";
    }

    // Append message to chat
    function appendMessage(msg) {
      const chatBox = document.getElementById("chat");
      const msgEl = document.createElement("div");
      msgEl.className = "message";
      const timeStr = formatTime(msg.timestamp);
      
      if (msg.isSystem) {
        msgEl.classList.add("system");
        msgEl.innerHTML = `
          <div><i class="fas fa-info-circle"></i> ${msg.text}</div>
          <span class="message-time">${timeStr}</span>
        `;
      } else if (msg.sender === loggedInUser) {
        msgEl.classList.add("user");
        let messageContent = '';
        
        if (msg.text && msg.text.trim() !== '') {
          messageContent += `<div class="message-text">${msg.text}</div>`;
        }
        
        if (msg.files && msg.files.length > 0) {
          messageContent += `<div class="message-files">`;
          msg.files.forEach(file => {
            messageContent += renderFileAttachment(file);
          });
          messageContent += `</div>`;
        }
        
        msgEl.innerHTML = `${messageContent}<span class="message-time">${timeStr}</span>`;
      } else {
        msgEl.classList.add("other");
        let messageContent = '';
        
        messageContent += `<div class="message-sender"><i class="fas fa-user"></i> ${msg.sender}</div>`;
        
        if (msg.text && msg.text.trim() !== '') {
          messageContent += `<div class="message-text">${msg.text}</div>`;
        }
        
        if (msg.files && msg.files.length > 0) {
          messageContent += `<div class="message-files">`;
          msg.files.forEach(file => {
            messageContent += renderFileAttachment(file);
          });
          messageContent += `</div>`;
        }
        
        msgEl.innerHTML = `${messageContent}<span class="message-time">${timeStr}</span>`;
      }
      
      chatBox.appendChild(msgEl);
      
      // Add event listeners for file preview
      setTimeout(() => {
        msgEl.querySelectorAll('.file-attachment').forEach(attachment => {
          attachment.addEventListener('click', (e) => {
            if (!e.target.closest('.file-download-btn')) {
              const fileUrl = attachment.dataset.fileUrl;
              const fileName = attachment.dataset.fileName;
              const fileType = attachment.dataset.fileType;
              openFilePreview(fileUrl, fileName, fileType);
            }
          });
        });
      }, 100);
    }

    // Render file attachment
    function renderFileAttachment(file) {
      const fileType = file.type || getFileTypeFromName(file.name);
      const fileIcon = getFileIconByType(fileType);
      const isImage = fileType.startsWith('image/');
      
      return `
        <div class="file-attachment" 
             data-file-url="${file.url}" 
             data-file-name="${file.name}" 
             data-file-type="${fileType}">
          <div class="file-attachment-icon">${fileIcon}</div>
          <div class="file-attachment-info">
            <div class="file-attachment-name">${file.name}</div>
            <div class="file-attachment-size">${file.size ? formatFileSize(file.size) : ''}</div>
          </div>
          ${isImage ? 
            `<div class="file-attachment-preview">
              <img src="${file.url}" alt="${file.name}" loading="lazy">
            </div>` : ''
          }
          <a href="${file.url}" download="${file.name}" class="file-download-btn">
            <i class="fas fa-download"></i>
          </a>
        </div>
      `;
    }

    // Get file type from name
    function getFileTypeFromName(filename) {
      const ext = filename.split('.').pop().toLowerCase();
      const typeMap = {
        'jpg': 'image/jpeg', 'jpeg': 'image/jpeg', 'png': 'image/png',
        'gif': 'image/gif', 'pdf': 'application/pdf', 'doc': 'application/msword',
        'docx': 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'txt': 'text/plain', 'zip': 'application/zip', 'rar': 'application/x-rar-compressed',
        '7z': 'application/x-7z-compressed'
      };
      return typeMap[ext] || 'application/octet-stream';
    }

    // Get file icon by type
    function getFileIconByType(fileType) {
      if (fileType.startsWith('image/')) {
        return '<i class="fas fa-image"></i>';
      } else if (fileType === 'application/pdf') {
        return '<i class="fas fa-file-pdf"></i>';
      } else if (fileType.includes('word') || fileType.includes('document')) {
        return '<i class="fas fa-file-word"></i>';
      } else if (fileType === 'text/plain') {
        return '<i class="fas fa-file-alt"></i>';
      } else if (fileType.includes('zip') || fileType.includes('rar') || fileType.includes('7z')) {
        return '<i class="fas fa-file-archive"></i>';
      } else {
        return '<i class="fas fa-file"></i>';
      }
    }

    // ==================== SOCKET EVENT HANDLERS ====================

    // Socket connection events
    socket.on("connect", () => {
      console.log('Connected to socket server');
      // Reset user list when reconnecting
      userListElements.clear();
      userListRendered = false;
    });

    socket.on("connect_error", (error) => {
      console.error('Connection error:', error);
      showToast('Connection lost. Reconnecting...', true);
    });

    socket.on("disconnect", () => {
      showToast("Disconnected from server. Reconnecting...", true);
    });

    // Online users list - FIXED: Properly handle user list updates
    socket.on("userList", (users) => {
      onlineUsers = users;
      updateUserList(users);
      
      // Update status of currently selected user
      if (selectedUser && currentRoomType === 'private') {
        updateUserStatus(selectedUser);
      }
    });

    // ==================== USER LIST MANAGEMENT ====================

    // Update user list with proper deduplication
    function updateUserList(users) {
      const userListEl = document.getElementById("userList");
      const userListContent = document.getElementById("userListContent");
      const emptyState = document.getElementById("userListEmpty");
      
      // Filter out current user
      const filteredUsers = users.filter(u => u !== loggedInUser);
      
      // Update the count in the header
      const headerElement = userListEl.querySelector('h3');
      if (headerElement) {
        headerElement.innerHTML = `<i class="fas fa-users"></i> Online Users (${filteredUsers.length})`;
      }
      
      // Hide empty state if we have users
      if (filteredUsers.length > 0) {
        emptyState.style.display = 'none';
        userListContent.style.display = 'block';
      } else {
        emptyState.style.display = 'block';
        userListContent.style.display = 'none';
        userListContent.innerHTML = '';
        userListElements.clear();
        return;
      }
      
      // Create a set of current usernames for quick lookup
      const currentUsernames = new Set(filteredUsers);
      
      // Remove users that are no longer online
      for (const [username, element] of userListElements.entries()) {
        if (!currentUsernames.has(username)) {
          element.remove();
          userListElements.delete(username);
        }
      }
      
      // Add or update existing users
      filteredUsers.forEach(async (username) => {
        const notificationCount = notifications.private[username] || 0;
        
        // Check if user already exists in the DOM
        if (userListElements.has(username)) {
          // Update existing element
          const existingElement = userListElements.get(username);
          updateUserElement(existingElement, username, notificationCount);
        } else {
          // Create new element
          const userEl = await createUserElement(username, notificationCount);
          userListContent.appendChild(userEl);
          userListElements.set(username, userEl);
        }
      });
      
      // Ensure elements are in the correct order
      reorderUserElements(filteredUsers);
    }

    // Create user element
    async function createUserElement(username, notificationCount) {
      const userEl = document.createElement("div");
      userEl.className = "user-item";
      userEl.dataset.username = username;
      
      // Load user avatar
      let avatarUrl = "https://cdn-icons-png.flaticon.com/512/149/149071.png";
      try {
        const response = await fetch(`http://localhost:7772/api/users/profile/${username}`);
        if (response.ok) {
          const user = await response.json();
          if (user.profile?.avatar) {
            avatarUrl = user.profile.avatar;
          }
        }
      } catch (err) {
        console.error('Error loading user avatar:', err);
      }
      
      userEl.innerHTML = `
        <div class="user-info-small">
          <img src="${avatarUrl}" alt="${username}" class="user-avatar">
          <span class="username">${username}</span>
        </div>
        <div class="user-actions">
          
          ${notificationCount > 0 ? `<span class="notification-count">${notificationCount}</span>` : ''}
        </div>
      `;
      
      // Add click handlers
      setTimeout(() => {
        userEl.querySelector('.user-info-small').addEventListener('click', () => {
          selectPrivateChat(username, userEl);
        });
        
        userEl.querySelector('.profile-view-btn').addEventListener('click', (e) => {
          e.stopPropagation();
          openProfileModal(username, false);
        });
      }, 100);
      
      return userEl;
    }

    // Update existing user element
    function updateUserElement(element, username, notificationCount) {
      // Update notification badge
      const badge = element.querySelector('.notification-count');
      if (notificationCount > 0) {
        if (!badge) {
          const newBadge = document.createElement('span');
          newBadge.className = 'notification-count';
          newBadge.textContent = notificationCount;
          element.querySelector('.user-actions').appendChild(newBadge);
        } else {
          badge.textContent = notificationCount;
        }
      } else if (badge) {
        badge.remove();
      }
    }

    // Reorder user elements to match the server order
    function reorderUserElements(userOrder) {
      const userListContent = document.getElementById("userListContent");
      if (!userListContent) return;
      
      // Create a map of elements by username for quick access
      const elementsMap = new Map();
      const existingElements = Array.from(userListContent.children);
      
      existingElements.forEach(element => {
        const username = element.dataset.username;
        if (username) {
          elementsMap.set(username, element);
        }
      });
      
      // Clear and re-add in correct order
      userListContent.innerHTML = '';
      
      userOrder.forEach(username => {
        if (username !== loggedInUser && elementsMap.has(username)) {
          userListContent.appendChild(elementsMap.get(username));
        }
      });
    }

    // Notifications
    socket.on("notifications", (data) => {
      notifications = data;
      updateNotificationDisplay();
    });

    // Typing indicators
    document.getElementById("message").addEventListener("input", () => {
      if (currentRoomType === 'private' && selectedUser) {
        socket.emit("typing", { toUser: selectedUser, roomType: 'private' });
        clearTimeout(typingTimeout);
        typingTimeout = setTimeout(() => {
          socket.emit("stopTyping", { toUser: selectedUser, roomType: 'private' });
        }, 1000);
      } else if (currentRoomType === 'group' && currentRoom) {
        socket.emit("typing", { roomType: 'group', groupName: currentRoom });
        clearTimeout(typingTimeout);
        typingTimeout = setTimeout(() => {
          socket.emit("stopTyping", { roomType: 'group', groupName: currentRoom });
        }, 1000);
      }
    });

    socket.on("typing", ({ from, roomType, groupName }) => {
      const typingStatus = document.getElementById("typingStatus");
      if (roomType === 'private' && from === selectedUser) {
        typingStatus.innerHTML = `<i class="fas fa-pencil-alt"></i> ${from} is typing...`;
      } else if (roomType === 'group' && groupName === currentRoom) {
        typingStatus.innerHTML = `<i class="fas fa-pencil-alt"></i> ${from} is typing...`;
      }
    });

    socket.on("stopTyping", ({ from, roomType, groupName }) => {
      const typingStatus = document.getElementById("typingStatus");
      if ((roomType === 'private' && from === selectedUser) || 
          (roomType === 'group' && groupName === currentRoom)) {
        typingStatus.innerHTML = '';
      }
    });

    // Message handlers
    socket.on("privateMessage", ({ from, message, timestamp, files }) => {
      if (currentRoomType === 'private' && (from === selectedUser || from === loggedInUser)) {
        appendMessage({ sender: from, text: message, timestamp, files: files });
        const chatBox = document.getElementById("chat");
        chatBox.scrollTop = chatBox.scrollHeight;
      }
    });

    socket.on("groupMessage", ({ from, message, timestamp, isSystem, files }) => {
      if (currentRoomType !== 'group') return;
      appendMessage({ sender: from, text: message, timestamp, isSystem: isSystem, files: files });
      const chatBox = document.getElementById("chat");
      chatBox.scrollTop = chatBox.scrollHeight;
    });

    socket.on("publicMessage", ({ from, message, timestamp, files }) => {
      if (currentRoomType !== 'global') return;
      appendMessage({ sender: from, text: message, timestamp, files: files });
      const chatBox = document.getElementById("chat");
      chatBox.scrollTop = chatBox.scrollHeight;
    });

    // Load messages
    socket.on("loadMessages", (messages) => {
      const chatBox = document.getElementById("chat");
      chatBox.innerHTML = "";
      
      if (messages.length === 0) {
        chatBox.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-comment-slash"></i>
            <div>No messages yet. Start the conversation!</div>
          </div>
        `;
        return;
      }
      
      messages.forEach(msg => {
        appendMessage(msg);
      });
      chatBox.scrollTop = chatBox.scrollHeight;
    });

    // ==================== PRIVATE CHAT ====================

    // Select private chat
    function selectPrivateChat(username, element) {
      selectedUser = username;
      currentRoom = [loggedInUser, selectedUser].sort().join("_");
      currentRoomType = 'private';

      loadUserProfileForChat(username);

      // Update UI
      document.querySelectorAll(".user-item").forEach(u => u.classList.remove("user-selected"));
      document.querySelectorAll(".group-item").forEach(g => g.classList.remove("group-selected"));
      if (element) element.classList.add("user-selected");
      
      document.getElementById("chatTitle").innerHTML = `<i class="fas fa-user"></i> ${username}`;
      document.getElementById("chatSubtitle").style.display = "flex";
      document.getElementById("groupInfo").style.display = "none";
      
      document.getElementById("chat").innerHTML = '<div class="empty-state"><i class="fas fa-spinner fa-spin"></i><div>Loading messages...</div></div>';
      document.getElementById("groupManage").style.display = "none";

      updateUserStatus(username);
      updateInputState();
      
      // Clear notifications
      if (notifications.private[username]) {
        notifications.private[username] = 0;
        socket.emit("markAsRead", { type: 'private', target: username });
        updateNotificationDisplay();
      }
      
      socket.emit("joinRoom", { selectedUser: username });
    }

    // Update user status
    function updateUserStatus(username) {
      const isOnline = onlineUsers.includes(username);
      const statusIndicator = document.getElementById('statusIndicator');
      const statusText = document.getElementById('statusText');
      const chatSubtitle = document.getElementById('chatSubtitle');
      
      if (username && currentRoomType === 'private') {
        chatSubtitle.style.display = 'flex';
        if (isOnline) {
          statusIndicator.className = 'status-indicator status-online';
          statusText.textContent = 'Online';
        } else {
          statusIndicator.className = 'status-indicator status-offline';
          statusText.textContent = 'Offline';
        }
      } else {
        chatSubtitle.style.display = 'none';
      }
    }

    // ==================== GLOBAL CHAT ====================

    // Open global chat
    document.getElementById("openGlobal").onclick = () => {
      selectedUser = null;
      currentRoom = "global_room";
      currentRoomType = 'global';
      
      document.getElementById("chatTitle").innerHTML = `🌍 Global Chat`;
      document.getElementById("chatSubtitle").style.display = "none";
      document.getElementById("groupInfo").style.display = "none";
      
      document.getElementById("chat").innerHTML = '<div class="empty-state"><i class="fas fa-spinner fa-spin"></i><div>Loading messages...</div></div>';
      document.getElementById("groupManage").style.display = "none";
      
      document.querySelectorAll(".user-item").forEach(u => u.classList.remove("user-selected"));
      document.querySelectorAll(".group-item").forEach(g => g.classList.remove("group-selected"));
      
      // Clear global notifications
      notifications.global = 0;
      socket.emit("markAsRead", { type: 'global' });
      updateNotificationDisplay();
      
      updateInputState();
      socket.emit("joinGlobal");
      loadGlobalMessages();
    };

    // Load global messages
    async function loadGlobalMessages() {
      try {
        const res = await fetch(`http://localhost:7772/api/messages/global`);
        
        if (!res.ok) {
          throw new Error(`HTTP error! status: ${res.status}`);
        }
        
        const messages = await res.json();
        const chatBox = document.getElementById("chat");
        chatBox.innerHTML = "";
        
        if (!Array.isArray(messages) || messages.length === 0) {
          chatBox.innerHTML = `
            <div class="empty-state">
              <i class="fas fa-comment-slash"></i>
              <div>No messages in global chat yet. Be the first to say hello!</div>
            </div>
          `;
          return;
        }
        
        messages.forEach(msg => {
          appendMessage(msg);
        });
        chatBox.scrollTop = chatBox.scrollHeight;
      } catch (err) {
        console.error('Error loading global messages:', err);
        showToast('Failed to load global messages', true);
        
        const chatBox = document.getElementById("chat");
        chatBox.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-exclamation-triangle"></i>
            <div>Failed to load global messages</div>
          </div>
        `;
      }
    }

    // ==================== RECENT CHATS ====================

    // Open recent chats modal
    async function openRecentChatsModal() {
      const modal = document.getElementById('recentChatsModal');
      modal.style.display = 'block';
      await loadRecentChats();
    }

    function closeRecentChatsModal() {
      document.getElementById('recentChatsModal').style.display = 'none';
    }

    // Load recent chats
    async function loadRecentChats() {
      try {
        const response = await fetch(`http://localhost:7772/api/users/recent-chats/${loggedInUser}`);
        if (!response.ok) {
          throw new Error('Failed to load recent chats');
        }
        
        const data = await response.json();
        recentChats = data.privateChats || [];
        renderRecentChats();
      } catch (err) {
        console.error('Error loading recent chats:', err);
        showToast('Failed to load recent chats', true);
      }
    }

    // Render recent chats
    function renderRecentChats() {
      const recentChatsList = document.getElementById('recentChatsList');
      
      if (recentChats.length === 0) {
        recentChatsList.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-comment-slash"></i>
            <div>No recent chats yet</div>
          </div>
        `;
        return;
      }
      
      recentChatsList.innerHTML = '';
      
      recentChats.forEach(chat => {
        const chatItem = document.createElement('div');
        chatItem.className = 'user-item';
        
        let lastMsgPreview = chat.lastMessage?.text || '📎 File';
        if (lastMsgPreview.length > 30) {
          lastMsgPreview = lastMsgPreview.substring(0, 30) + '...';
        }
        
        chatItem.innerHTML = `
          <div class="user-info-small">
            <span class="status-indicator ${onlineUsers.includes(chat.partner) ? 'status-online' : 'status-offline'}"></span>
            <span>${chat.partner}</span>
          </div>
          <div class="recent-chat-info">${lastMsgPreview}</div>
          ${chat.unreadCount > 0 ? `<span class="notification-count">${chat.unreadCount}</span>` : ''}
        `;
        
        chatItem.addEventListener('click', () => {
          selectPrivateChat(chat.partner, chatItem);
          closeRecentChatsModal();
        });
        
        recentChatsList.appendChild(chatItem);
      });
    }

    // ==================== PROFILE MODAL ====================

    // Open profile modal
    function openProfileModal(username, isOwnProfile) {
      const modal = document.getElementById('profileModal');
      const updateSection = document.getElementById('updateProfileSection');
      const editBioBtn = document.getElementById('editBioBtn');
      const profileAvatarOverlay = document.getElementById('profileAvatarOverlay');
      
      modal.style.display = 'block';
      updateSection.style.display = isOwnProfile ? 'block' : 'none';
      editBioBtn.style.display = isOwnProfile ? 'flex' : 'none';
      profileAvatarOverlay.style.display = isOwnProfile ? 'flex' : 'none';
      
      document.getElementById('profileModalTitle').textContent = isOwnProfile ? 'My Profile' : 'User Profile';
      loadProfileData(username);
    }

    function closeProfileModal() {
      document.getElementById("profileModal").style.display = "none";
    }

    // Load profile data
    async function loadProfileData(username) {
      try {
        const response = await fetch(`http://localhost:7772/api/users/profile/${username}`);
        if (!response.ok) {
          throw new Error('Failed to load profile');
        }
        
        const user = await response.json();
        updateProfileUI(user);
      } catch (err) {
        console.error('Error loading profile:', err);
        showToast('Failed to load profile', true);
      }
    }

    // Update profile UI
    function updateProfileUI(user) {
      document.getElementById('profileUsername').textContent = user.name;
      document.getElementById('profileEmail').textContent = user.email;
      document.getElementById('profileBioDisplay').textContent = user.profile?.bio || 'No bio yet';
      document.getElementById('profileBioInput').value = user.profile?.bio || '';
      document.getElementById('profileStatus').textContent = user.profile?.status || 'Available';
      
      if (user.profile?.avatar) {
        document.getElementById('profileAvatar').src = user.profile.avatar;
      }
      
      // Format dates
      if (user.profile?.joinedAt) {
        document.getElementById('profileJoinedAt').textContent = new Date(user.profile.joinedAt).toLocaleDateString();
      }
      
      if (user.profile?.lastSeen) {
        const lastSeen = new Date(user.profile.lastSeen);
        const now = new Date();
        const diffMs = now - lastSeen;
        const diffMins = Math.floor(diffMs / 60000);
        
        if (diffMins < 1) {
          document.getElementById('profileLastSeen').textContent = 'Just now';
        } else if (diffMins < 60) {
          document.getElementById('profileLastSeen').textContent = `${diffMins} minutes ago`;
        } else if (diffMins < 1440) {
          document.getElementById('profileLastSeen').textContent = `${Math.floor(diffMins/60)} hours ago`;
        } else {
          document.getElementById('profileLastSeen').textContent = lastSeen.toLocaleDateString();
        }
      }
      
      // Update online status
      const isOnline = onlineUsers.includes(user.name);
      const onlineStatusEl = document.getElementById('profileOnlineStatus');
      if (isOnline) {
        onlineStatusEl.innerHTML = '<i class="fas fa-circle" style="font-size: 10px; color: var(--success-color);"></i> Online';
        onlineStatusEl.style.color = "var(--success-color)";
      } else {
        onlineStatusEl.innerHTML = '<i class="fas fa-circle" style="font-size: 10px; color: var(--text-light);"></i> Offline';
        onlineStatusEl.style.color = "var(--text-light)";
      }
    }

    // ==================== GROUP FUNCTIONALITY ====================

    // Initialize group modals
    function initializeGroupModals() {
      // Create Group Modal
      document.getElementById("createGroupBtn").onclick = openCreateGroupModal;
      document.getElementById("closeModalBtn").onclick = closeCreateGroupModal;
      document.getElementById("cancelCreateGroup").onclick = closeCreateGroupModal;
      document.getElementById("confirmCreateGroup").onclick = createGroup;
      
      // Add Member Modal
      document.getElementById("addMemberBtn").onclick = openAddMemberModal;
      document.getElementById("closeAddModalBtn").onclick = closeAddMemberModal;
      document.getElementById("cancelAddMember").onclick = closeAddMemberModal;
      document.getElementById("confirmAddMember").onclick = confirmAddMember;
      
      // Remove Member Modal
      document.getElementById("removeMemberBtn").onclick = openRemoveMemberModal;
      document.getElementById("closeRemoveModalBtn").onclick = closeRemoveMemberModal;
      document.getElementById("cancelRemoveMember").onclick = closeRemoveMemberModal;
      document.getElementById("confirmRemoveMember").onclick = confirmRemoveMember;
      
      // Delete Group
      document.getElementById("deleteGroupBtn").onclick = deleteGroup;
      
      // Profile Modal
      document.getElementById('userProfileBtn').addEventListener('click', () => {
        openProfileModal(loggedInUser, true);
      });
      document.getElementById("closeProfileModalBtn").onclick = closeProfileModal;
      
      // Recent Chats Modal
      document.getElementById('openRecentChats').addEventListener('click', openRecentChatsModal);
      document.getElementById('closeRecentModalBtn').addEventListener('click', closeRecentChatsModal);
      document.getElementById('closeRecentChats').addEventListener('click', closeRecentChatsModal);
      
      // File Preview Modal
      document.getElementById('closeFilePreviewBtn').addEventListener('click', closeFilePreviewModal);
      document.getElementById('closePreviewBtn').addEventListener('click', closeFilePreviewModal);
    }

    // ==================== GROUP MODAL FUNCTIONS ====================

    // Create Group Modal
    function openCreateGroupModal() {
      const modal = document.getElementById("createGroupModal");
      modal.style.display = "block";
      document.getElementById("newGroupName").value = "";
      selectedGroupMembers.clear();
      updateSelectedMembersDisplay();
      updateCreateButtonState();
      populateAvailableMembers();
    }

    function closeCreateGroupModal() {
      document.getElementById("createGroupModal").style.display = "none";
      selectedGroupMembers.clear();
    }

    function populateAvailableMembers() {
      const availableMembersDiv = document.getElementById("availableMembers");
      const currentUser = loggedInUser;
      const onlineUsersList = [...onlineUsers].filter(user => user !== currentUser);
      
      if (onlineUsersList.length === 0) {
        availableMembersDiv.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-users"></i>
            <div>No other users online</div>
          </div>
        `;
        return;
      }
      
      availableMembersDiv.innerHTML = "";
      onlineUsersList.forEach(username => {
        const memberDiv = document.createElement("div");
        memberDiv.className = "member-item";
        memberDiv.innerHTML = `
          <div class="member-info">
            <span class="status-indicator status-online"></span>
            <span>${username}</span>
          </div>
          <button class="select-member-btn" data-username="${username}">
            <i class="fas fa-plus"></i> Add
          </button>
        `;
        availableMembersDiv.appendChild(memberDiv);
      });
      
      // Search functionality
      document.getElementById("searchMember").addEventListener("input", (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const memberItems = availableMembersDiv.querySelectorAll('.member-item');
        
        memberItems.forEach(item => {
          const username = item.querySelector('.member-info span:nth-child(2)').textContent.toLowerCase();
          item.style.display = username.includes(searchTerm) ? 'flex' : 'none';
        });
      });
      
      // Add click event listeners
      setTimeout(() => {
        availableMembersDiv.querySelectorAll('.select-member-btn').forEach(btn => {
          btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const username = btn.getAttribute('data-username');
            const memberItem = btn.closest('.member-item');
            
            if (selectedGroupMembers.has(username)) {
              selectedGroupMembers.delete(username);
              memberItem.classList.remove('selected');
              btn.innerHTML = '<i class="fas fa-plus"></i> Add';
              btn.classList.remove('selected');
            } else {
              selectedGroupMembers.add(username);
              memberItem.classList.add('selected');
              btn.innerHTML = '<i class="fas fa-check"></i> Added';
              btn.classList.add('selected');
            }
            
            updateSelectedMembersDisplay();
            updateCreateButtonState();
          });
        });
      }, 100);
    }

    function updateSelectedMembersDisplay() {
      const selectedMembersDiv = document.getElementById("selectedMembers");
      
      if (selectedGroupMembers.size === 0) {
        selectedMembersDiv.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-user-plus"></i>
            <div>No members selected yet</div>
          </div>
        `;
        selectedMembersDiv.classList.remove("has-members");
        return;
      }
      
      selectedMembersDiv.classList.add("has-members");
      selectedMembersDiv.innerHTML = "";
      selectedGroupMembers.forEach(username => {
        const tag = document.createElement("div");
        tag.className = "selected-member-tag";
        tag.innerHTML = `
          ${username}
          <button class="remove-member" data-username="${username}">
            <i class="fas fa-times"></i>
          </button>
        `;
        selectedMembersDiv.appendChild(tag);
      });
      
      // Add event listeners to remove buttons
      setTimeout(() => {
        selectedMembersDiv.querySelectorAll('.remove-member').forEach(btn => {
          btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const username = btn.getAttribute('data-username');
            selectedGroupMembers.delete(username);
            
            // Update the button in available members
            const memberItems = document.querySelectorAll('.member-item');
            memberItems.forEach(item => {
              const itemUsername = item.querySelector('.member-info span:nth-child(2)').textContent;
              if (itemUsername === username) {
                item.classList.remove('selected');
                const selectBtn = item.querySelector('.select-member-btn');
                selectBtn.innerHTML = '<i class="fas fa-plus"></i> Add';
                selectBtn.classList.remove('selected');
              }
            });
            
            updateSelectedMembersDisplay();
            updateCreateButtonState();
          });
        });
      }, 100);
    }

    function updateCreateButtonState() {
      const groupName = document.getElementById("newGroupName").value.trim();
      const createBtn = document.getElementById("confirmCreateGroup");
      createBtn.disabled = !(groupName && selectedGroupMembers.size > 0);
    }

    function createGroup() {
      const groupName = document.getElementById("newGroupName").value.trim();
      
      if (!groupName) {
        showToast("Please enter a group name", true);
        return;
      }
      
      if (selectedGroupMembers.size === 0) {
        showToast("Please select at least one member", true);
        return;
      }
      
      const members = Array.from(selectedGroupMembers);
      socket.emit("createGroup", { groupName: groupName, members: members });
      closeCreateGroupModal();
      showToast("Creating group...");
    }

    // Group List
    socket.on("groupList", (groups) => {
      const groupListEl = document.getElementById("groupList");
      groupListEl.innerHTML = "";
      
      if (!groups || groups.length === 0) {
        const empty = document.createElement("div");
        empty.className = "empty-state";
        empty.innerHTML = `
          <i class="fas fa-user-group"></i>
          <div>No groups yet. Create one!</div>
        `;
        groupListEl.appendChild(empty);
        return;
      }
      
      groups.forEach(groupName => {
        const notificationCount = notifications.groups[groupName] || 0;
        const div = document.createElement("div");
        div.classList.add("group-item");
        div.innerHTML = `
          <div class="group-info-small">
            <i class="fas fa-user-group" style="color: var(--primary-color);"></i>
            <span>${groupName}</span>
          </div>
          ${notificationCount > 0 ? `<span class="notification-count">${notificationCount}</span>` : ''}
        `;
        
        div.onclick = () => {
          selectGroupChat(groupName, div);
        };
        
        groupListEl.appendChild(div);
      });
    });

    // Select group chat
    function selectGroupChat(groupName, element) {
      selectedUser = null;
      currentRoom = groupName;
      currentRoomType = 'group';
      
      // UI updates
      document.querySelectorAll(".user-item").forEach(u => u.classList.remove("user-selected"));
      document.querySelectorAll(".group-item").forEach(el => el.classList.remove("group-selected"));
      if (element) element.classList.add("group-selected");
      
      document.getElementById("chatTitle").innerHTML = `<i class="fas fa-user-group"></i> ${groupName}`;
      document.getElementById("chatSubtitle").style.display = "none";
      document.getElementById("groupInfo").style.display = "flex";
      document.getElementById("memberCount").textContent = "Loading...";
      document.getElementById("ownerBadge").style.display = "none";
      
      document.getElementById("chat").innerHTML = '<div class="empty-state"><i class="fas fa-spinner fa-spin"></i><div>Loading messages...</div></div>';
      document.getElementById("groupManage").style.display = "grid";
      
      // Clear notifications
      if (notifications.groups[groupName]) {
        notifications.groups[groupName] = 0;
        socket.emit("markAsRead", { type: 'group', target: groupName });
        updateNotificationDisplay();
      }
      
      updateInputState();
      socket.emit("joinGroup", { groupName: groupName });
      socket.emit("getGroupInfo", { groupName: groupName });
    }

    // Group events
    socket.on("groupCreated", ({ groupName, members, owner }) => {
      showToast(`Group "${groupName}" created with ${members.length} members`);
      selectGroupChat(groupName);
    });

    socket.on("groupInfo", ({ groupName, owner, members, isOwner }) => {
      if (currentRoom !== groupName) return;
      currentGroupMembers = members;
      document.getElementById("memberCount").textContent = `${members.length} members`;
      document.getElementById("ownerBadge").style.display = isOwner ? "inline" : "none";
    });

    socket.on("memberAdded", ({ member, addedBy }) => {
      if (currentRoomType === 'group') {
        showToast(`${member} was added to the group by ${addedBy}`);
      }
    });

    socket.on("memberRemoved", ({ member, removedBy }) => {
      showToast(`${member} was removed from the group by ${removedBy}`);
      if (member === loggedInUser && currentRoomType === 'group') {
        resetChat();
      }
    });

    socket.on("groupDeleted", ({ groupName, deletedBy }) => {
      showToast(`Group "${groupName}" was deleted by ${deletedBy}`);
      if (currentRoomType === 'group' && currentRoom === groupName) {
        resetChat();
      }
    });

    // Add Member Modal
    function openAddMemberModal() {
      if (currentRoomType !== 'group' || !currentRoom) { 
        showToast("Select a group first", true); 
        return; 
      }
      
      const modal = document.getElementById("addMemberModal");
      modal.style.display = "block";
      selectedUserToAdd = null;
      populateAvailableUsersToAdd();
      document.getElementById("confirmAddMember").disabled = true;
      document.getElementById("selectedUserToAdd").innerHTML = `
        <div class="empty-state">
          <i class="fas fa-user-plus"></i>
          <div>No user selected</div>
        </div>
      `;
      document.getElementById("selectedUserToAdd").classList.remove("has-members");
      document.getElementById("searchUserToAdd").value = "";
    }

    function closeAddMemberModal() {
      document.getElementById("addMemberModal").style.display = "none";
      selectedUserToAdd = null;
    }

    function populateAvailableUsersToAdd() {
      const usersList = document.getElementById("availableUsersToAdd");
      
      if (!currentGroupMembers || currentGroupMembers.length === 0) {
        usersList.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-user-slash"></i>
            <div>Cannot load group members</div>
          </div>
        `;
        return;
      }
      
      const availableUsers = onlineUsers.filter(user => 
        user !== loggedInUser && !currentGroupMembers.includes(user)
      );
      
      if (availableUsers.length === 0) {
        usersList.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-user-slash"></i>
            <div>No available users to add</div>
          </div>
        `;
        return;
      }
      
      usersList.innerHTML = "";
      
      availableUsers.forEach(username => {
        const userDiv = document.createElement("div");
        userDiv.className = "member-item";
        userDiv.setAttribute("data-username", username);
        userDiv.innerHTML = `
          <div class="member-info">
            <span class="status-indicator status-online"></span>
            <span>${username}</span>
          </div>
          <button class="select-member-btn add-select-btn" data-username="${username}">
            <i class="fas fa-plus"></i> Select
          </button>
        `;
        usersList.appendChild(userDiv);
      });
      
      // Add event listeners
      setTimeout(() => {
        usersList.querySelectorAll('.add-select-btn').forEach(btn => {
          btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const username = btn.getAttribute('data-username');
            selectUserToAdd(username);
          });
        });
      }, 100);
      
      // Search functionality
      document.getElementById("searchUserToAdd").addEventListener("input", (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const userItems = usersList.querySelectorAll('.member-item');
        
        userItems.forEach(item => {
          const username = item.querySelector('.member-info span:nth-child(2)').textContent.toLowerCase();
          item.style.display = username.includes(searchTerm) ? 'flex' : 'none';
        });
      });
    }

    function selectUserToAdd(username) {
      selectedUserToAdd = username;
      const selectedDiv = document.getElementById("selectedUserToAdd");
      selectedDiv.innerHTML = `
        <div class="selected-member-tag">
          ${username}
          <button class="remove-member" onclick="deselectUserToAdd()">
            <i class="fas fa-times"></i>
          </button>
        </div>
      `;
      selectedDiv.classList.add("has-members");
      document.getElementById("confirmAddMember").disabled = false;
      
      // Highlight selected user
      document.querySelectorAll('.member-item').forEach(item => {
        item.classList.remove('selected');
        const btn = item.querySelector('.select-member-btn');
        if (btn) {
          btn.innerHTML = '<i class="fas fa-plus"></i> Select';
          btn.classList.remove('selected');
        }
      });
      
      const selectedItem = document.querySelector(`.member-item[data-username="${username}"]`);
      if (selectedItem) {
        selectedItem.classList.add('selected');
        const btn = selectedItem.querySelector('.select-member-btn');
        if (btn) {
          btn.innerHTML = '<i class="fas fa-check"></i> Selected';
          btn.classList.add('selected');
        }
      }
    }

    window.deselectUserToAdd = function() {
      selectedUserToAdd = null;
      const selectedDiv = document.getElementById("selectedUserToAdd");
      selectedDiv.innerHTML = `
        <div class="empty-state">
          <i class="fas fa-user-plus"></i>
          <div>No user selected</div>
        </div>
      `;
      selectedDiv.classList.remove("has-members");
      document.getElementById("confirmAddMember").disabled = true;
      
      document.querySelectorAll('.member-item').forEach(item => {
        item.classList.remove('selected');
        const btn = item.querySelector('.select-member-btn');
        if (btn) {
          btn.innerHTML = '<i class="fas fa-plus"></i> Select';
          btn.classList.remove('selected');
        }
      });
    };

    function confirmAddMember() {
      if (!selectedUserToAdd || !currentRoom) {
        showToast("Please select a user to add", true);
        return;
      }
      
      if (currentGroupMembers.includes(selectedUserToAdd)) {
        showToast(`${selectedUserToAdd} is already in the group`, true);
        return;
      }
      
      socket.emit("addMember", { groupName: currentRoom, member: selectedUserToAdd });
      showToast(`Adding ${selectedUserToAdd} to the group...`);
      closeAddMemberModal();
    }

    // Remove Member Modal
    function openRemoveMemberModal() {
      if (currentRoomType !== 'group' || !currentRoom) { 
        showToast("Select a group first", true); 
        return; 
      }
      
      const modal = document.getElementById("removeMemberModal");
      modal.style.display = "block";
      selectedMemberToRemove = null;
      populateGroupMembersList();
      document.getElementById("confirmRemoveMember").disabled = true;
    }

    function closeRemoveMemberModal() {
      document.getElementById("removeMemberModal").style.display = "none";
      selectedMemberToRemove = null;
    }

    function populateGroupMembersList() {
      const membersList = document.getElementById("groupMembersList");
      
      if (!currentGroupMembers || currentGroupMembers.length === 0) {
        membersList.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <div>No members found in this group</div>
          </div>
        `;
        return;
      }
      
      const membersToShow = currentGroupMembers.filter(member => member !== loggedInUser);
      
      if (membersToShow.length === 0) {
        membersList.innerHTML = `
          <div class="empty-state">
            <i class="fas fa-user-slash"></i>
            <div>You are the only member in this group</div>
          </div>
        `;
        return;
      }
      
      membersList.innerHTML = "";
      
      membersToShow.forEach(member => {
        const memberDiv = document.createElement("div");
        memberDiv.className = "member-item";
        memberDiv.setAttribute("data-username", member);
        memberDiv.innerHTML = `
          <div class="member-info">
            <span class="status-indicator ${onlineUsers.includes(member) ? 'status-online' : 'status-offline'}"></span>
            <span>${member}</span>
            ${member === currentGroupMembers[0] ? '<span style="font-size: 11px; color: var(--success-color);">(Owner)</span>' : ''}
          </div>
          <button class="select-member-btn remove-select-btn" data-username="${member}">
            <i class="fas fa-user-minus"></i> Select
          </button>
        `;
        membersList.appendChild(memberDiv);
      });
      
      // Add event listeners
      setTimeout(() => {
        membersList.querySelectorAll('.remove-select-btn').forEach(btn => {
          btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const username = btn.getAttribute('data-username');
            selectMemberForRemoval(username, btn);
          });
        });
      }, 100);
    }

    function selectMemberForRemoval(username, button) {
      document.querySelectorAll('.member-item').forEach(item => {
        item.classList.remove('selected');
        const btn = item.querySelector('.select-member-btn');
        if (btn) {
          btn.innerHTML = '<i class="fas fa-user-minus"></i> Select';
          btn.classList.remove('selected');
        }
      });
      
      if (selectedMemberToRemove === username) {
        selectedMemberToRemove = null;
        document.getElementById("confirmRemoveMember").disabled = true;
      } else {
        selectedMemberToRemove = username;
        const memberItem = button.closest('.member-item');
        memberItem.classList.add('selected');
        button.innerHTML = '<i class="fas fa-check"></i> Selected';
        button.classList.add('selected');
        document.getElementById("confirmRemoveMember").disabled = false;
      }
    }

    function confirmRemoveMember() {
      if (!selectedMemberToRemove || !currentRoom) {
        showToast("Please select a member to remove", true);
        return;
      }
      
      if (currentGroupMembers[0] === selectedMemberToRemove) {
        showToast("Cannot remove the group owner", true);
        return;
      }
      
      if (confirm(`Are you sure you want to remove ${selectedMemberToRemove} from the group "${currentRoom}"?`)) {
        socket.emit("removeMember", { groupName: currentRoom, member: selectedMemberToRemove });
        showToast(`Removing ${selectedMemberToRemove} from the group...`);
        closeRemoveMemberModal();
      }
    }

    // Delete group
    function deleteGroup() {
      if (currentRoomType !== 'group' || !currentRoom) { 
        showToast("Select a group first", true); 
        return; 
      }
      
      if (confirm(`Are you sure you want to delete group "${currentRoom}"? This action cannot be undone.`)) {
        socket.emit("deleteGroup", { groupName: currentRoom });
        showToast(`Deleting group "${currentRoom}"...`);
      }
    }

    // Reset chat
    function resetChat() {
      selectedUser = null;
      currentRoom = null;
      currentRoomType = null;
      
      document.getElementById("chatTitle").innerHTML = `Select a user or group to chat`;
      document.getElementById("chatSubtitle").style.display = "none";
      document.getElementById("groupInfo").style.display = "none";
      document.getElementById("groupManage").style.display = "none";
      
      document.getElementById("chat").innerHTML = `
        <div class="empty-state">
          <i class="fas fa-comment-dots"></i>
          <div>Select a conversation to start chatting</div>
        </div>
      `;
      
      updateInputState();
    }

    // ==================== FILE PREVIEW MODAL ====================

    function openFilePreview(url, name, type) {
      const modalContent = document.getElementById('filePreviewModalContent');
      const downloadBtn = document.getElementById('downloadFileBtn');
      
      downloadBtn.href = url;
      downloadBtn.download = name;
      
      if (type.startsWith('image/')) {
        modalContent.innerHTML = `
          <img src="${url}" alt="${name}" style="max-width: 100%; max-height: 60vh; object-fit: contain; border-radius: 5px;">
          <p style="margin-top: 10px; color: var(--text-medium);">${name}</p>
        `;
      } else {
        modalContent.innerHTML = `
          <div style="font-size: 48px; color: var(--primary-color); margin-bottom: 20px;">
            ${getFileIconByType(type)}
          </div>
          <h4 style="margin-bottom: 10px;">${name}</h4>
          <p style="color: var(--text-medium); margin-bottom: 5px;">Type: ${type}</p>
        `;
      }
      
      document.getElementById('filePreviewModal').style.display = 'block';
    }

    function closeFilePreviewModal() {
      document.getElementById('filePreviewModal').style.display = 'none';
    }

    // ==================== NOTIFICATION HANDLING ====================

    function updateNotificationDisplay() {
      // Global notification badge
      const globalBadge = document.getElementById('globalNotification');
      if (notifications.global > 0) {
        globalBadge.textContent = notifications.global;
        globalBadge.style.display = 'flex';
      } else {
        globalBadge.style.display = 'none';
      }
      
      // Update user list notifications
      for (const [username, element] of userListElements.entries()) {
        const count = notifications.private[username] || 0;
        const badge = element.querySelector('.notification-count');
        
        if (count > 0) {
          if (!badge) {
            const newBadge = document.createElement('span');
            newBadge.className = 'notification-count';
            newBadge.textContent = count;
            element.querySelector('.user-actions').appendChild(newBadge);
          } else {
            badge.textContent = count;
          }
        } else if (badge) {
          badge.remove();
        }
      }
      
      // Update group list notifications
      document.querySelectorAll('.group-item').forEach(item => {
        const groupName = item.querySelector('.group-info-small span:nth-child(2)')?.textContent;
        if (!groupName) return;
        
        const badge = item.querySelector('.notification-count');
        const count = notifications.groups[groupName] || 0;
        
        if (count > 0) {
          if (!badge) {
            const newBadge = document.createElement('span');
            newBadge.className = 'notification-count';
            newBadge.textContent = count;
            item.appendChild(newBadge);
          } else {
            badge.textContent = count;
          }
        } else if (badge) {
          badge.remove();
        }
      });
    }

    // ==================== INITIALIZE EVENT LISTENERS ====================

    function initializeEventListeners() {
      // Profile editing
      document.getElementById('editBioBtn').addEventListener('click', () => {
        document.getElementById('profileBioDisplay').style.display = 'none';
        document.getElementById('profileBioEdit').style.display = 'block';
        document.getElementById('editBioBtn').style.display = 'none';
      });

      document.getElementById('cancelBioBtn').addEventListener('click', () => {
        document.getElementById('profileBioDisplay').style.display = 'block';
        document.getElementById('profileBioEdit').style.display = 'none';
        document.getElementById('editBioBtn').style.display = 'flex';
      });

      document.getElementById('saveBioBtn').addEventListener('click', async () => {
        const newBio = document.getElementById('profileBioInput').value.trim();
        
        try {
          const response = await fetch('http://localhost:7772/api/users/profile/update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username: loggedInUser, profileData: { bio: newBio } })
          });
          
          if (!response.ok) throw new Error('Failed to update bio');
          
          document.getElementById('profileBioDisplay').textContent = newBio || 'No bio yet';
          document.getElementById('profileBioDisplay').style.display = 'block';
          document.getElementById('profileBioEdit').style.display = 'none';
          document.getElementById('editBioBtn').style.display = 'flex';
          showToast('Bio updated successfully!');
        } catch (err) {
          console.error('Error updating bio:', err);
          showToast('Failed to update bio', true);
        }
      });

      // Avatar update
      document.getElementById('updateAvatarBtn').addEventListener('click', () => {
        const avatarUrl = document.getElementById('profileAvatarUrl').value.trim();
        if (avatarUrl) updateAvatar(avatarUrl);
      });

      // Close modals when clicking outside
      window.addEventListener('click', (event) => {
        const modals = ['profileModal', 'recentChatsModal', 'filePreviewModal', 
                       'createGroupModal', 'addMemberModal', 'removeMemberModal'];
        
        modals.forEach(modalId => {
          const modal = document.getElementById(modalId);
          if (event.target === modal) {
            switch(modalId) {
              case 'profileModal': closeProfileModal(); break;
              case 'recentChatsModal': closeRecentChatsModal(); break;
              case 'filePreviewModal': closeFilePreviewModal(); break;
              case 'createGroupModal': closeCreateGroupModal(); break;
              case 'addMemberModal': closeAddMemberModal(); break;
              case 'removeMemberModal': closeRemoveMemberModal(); break;
            }
          }
        });
      });
    }

    // Update avatar
    async function updateAvatar(avatarUrl) {
      try {
        const response = await fetch('http://localhost:7772/api/users/profile/update', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username: loggedInUser, profileData: { avatar: avatarUrl } })
        });
        
        if (!response.ok) throw new Error('Failed to update avatar');
        
        // Update all avatar displays
        document.getElementById('profileAvatar').src = avatarUrl;
        document.getElementById('chatHeaderAvatar').src = avatarUrl;
        showToast('Profile picture updated successfully!');
      } catch (err) {
        console.error('Error updating avatar:', err);
        showToast('Failed to update profile picture', true);
      }
    }

    // ==================== ERROR HANDLING ====================

    socket.on("error", ({ message }) => {
      showToast(message, true);
    });

    // ==================== CUSTOM CSS ====================

    function addCustomCSS() {
      const style = document.createElement('style');
      style.textContent = `
        .user-actions {
          opacity: 0;
          transition: opacity 0.3s;
          display: flex;
          gap: 5px;
          align-items: center;
        }
        
        .user-item .user-actions {
          opacity: 1;
        }
        
        .profile-view-btn {
          background: none;
          border: none;
          color: var(--primary-color);
          cursor: pointer;
          font-size: 16px;
          padding: 5px;
          border-radius: 50%;
          width: 30px;
          height: 30px;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        
        .profile-view-btn:hover {
          background: var(--bg-light);
          color: var(--primary-dark);
        }
        
        .recent-chat-info {
          font-size: 12px;
          color: var(--text-light);
          margin-top: 4px;
        }
        
        .user-avatar {
          width: 32px;
          height: 32px;
          border-radius: 50%;
          object-fit: cover;
          margin-right: 8px;
        }
        
        .username {
          flex: 1;
          overflow: hidden;
          text-overflow: ellipsis;
          white-space: nowrap;
        }
        
        #userListContent {
          display: flex;
          flex-direction: column;
          gap: 8px;
          padding: 10px;
          max-height: calc(100vh - 150px);
          overflow-y: auto;
        }
        
        .user-item {
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding: 10px;
          border-radius: 8px;
          cursor: pointer;
          transition: background-color 0.2s;
        }
        
        .user-item:hover {
          background-color: var(--bg-light);
        }
        
        .user-item.user-selected {
          background-color: var(--primary-light);
          border-left: 4px solid var(--primary-color);
        }
      `;
      document.head.appendChild(style);
    }
  </script>
</body>
</html>