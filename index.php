<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Simple Chat Vue + PHP</title>
  <script src="vuejs/vue.global.js"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="app" class="container">
  <h2>💬 Simple Chat Room</h2>
  <div v-if = "!ubah">
    <!-- Login/Register -->
    <div v-if="!loggedIn">

      <div v-if = "!noakun">
        <input v-model="username" placeholder="Username"><br><br>
        <input type="password" v-model="password" placeholder="Password"><br>
        <a href="#" @click="regist">Belum memiliki akun?</a><br><br>
        <button @click="login">Login</button>
        <p>{{ info }}</p>
      </div>
      <div v-else>
        <a href="#" class="back" @click = "back">←</a><br>
        <input v-model="username" placeholder="Username"><br><br>
        <input type="password" v-model="password" placeholder="Password"><br><br>
        <button @click="register">Register</button>
        <p>{{ info }}</p>
      </div>

    </div>

    <!-- Chat Room -->
    <div v-else>
      <div class="pilih">
        <div class="logout">
          <button @click="keluar">Log out</button>
        </div>
        <div class="ubah">
          <!--ubah sandi atau username-->
          <button @click="setting">Setting Akun</button>
        </div>
      </div>
      

      <div class="user-list">
        <strong>Online Users:</strong>
        <ul>
          <li v-for="u in users" :class="{active: u.status==='online'}">{{ u.username }} ({{ u.status }})</li>
        </ul>
      </div>

      <div class="chat-box">
        <div v-for="msg in messages" class="message">
          <strong>{{ msg.username }}:</strong> {{ msg.message }}
        </div>
      </div>

      <input v-model="newMessage" @keyup.enter="sendMessage" placeholder="Tulis pesan...">
      <button @click="sendMessage">Kirim</button>
    </div>
  </div>
  <div v-else>
    <h3>Edit Akun</h3>
      <a href="#" class="back" @click = "kembali">←</a><br>
      <input v-model="username" placeholder="Username"><br><br>
      <input type="password" v-model="password" placeholder="Password"><br>
      <button @click="change">Change</button>
      <p>{{ info }}</p>
  </div>
</div>

<script>
const { createApp } = Vue;

createApp({
  data() {
    return {
      username: '',
      password: '',
      info: '',
      loggedIn: false,
      ubah: false,
      noakun: false,
      user: {},
      newMessage: '',
      messages: [],
      users: []
    }
  },
  methods: {
    register() {
      fetch('register.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({username: this.username, password: this.password})
      }).then(r => r.json()).then(d => this.info = d.message);
    },
    login() {
      fetch('login.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({username: this.username, password: this.password})
      }).then(r => r.json()).then(d => {
        if(d.status === 'success') {
          this.loggedIn = true;
          this.user = d.user;
          this.loadMessages();
          this.loadUsers();
          setInterval(this.loadMessages, 2000);
          setInterval(this.loadUsers, 5000);
        } else {
          this.info = d.message;
        }
      });
    },
    regist() {
      this.noakun = true;
    },
    back(){
      this.noakun = false;
      this.info = '';
    },
    kembali(){
      this.ubah = false;
    },
    setting(){
      this.ubah = true;
      this.info = '';
    },
    change(){
      fetch('ubah.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        id: this.user.id,
        username: this.username,
        password: this.password
      })
      })
      .then(r => r.json())
      .then(data => {
        this.info = data.message;
        if (data.status === 'success') {
          this.ubah = false;
          this.user.username = this.username;
        }
      });
    },
    loadMessages() {
      fetch('get_message.php')
        .then(r => r.json())
        .then(data => this.messages = data);
    },
    loadUsers() {
      fetch('get_users.php')
        .then(r => r.json())
        .then(data => this.users = data);
    },
    sendMessage() {
      if(this.newMessage.trim() === '') return;
      fetch('send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({user_id: this.user.id, message: this.newMessage})
      });
      this.newMessage = '';
      this.loadMessages();
    },
    keluar(){
      fetch('logout.php',{
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({username: this.username, password: this.password})
      })
      this.loggedIn = false;
      this.username = '';
      this.password = '';
      this.info = '';
      this.message = [];
    },
  }
}).mount('#app');
</script>
</body>
</html>