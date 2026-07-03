# 🎬 DWatch

DWatch is a lightweight local video streaming and file sharing server built with PHP. It allows users to stream or download videos hosted on a local machine and securely share them with anyone over the internet using Cloudflare Tunnel.

To simplify access, DWatch also includes a QR Code generator that converts the public URL into a scannable QR code. Users can simply scan the QR code using their phone to instantly open the application or copy the URL without manually typing long links.

---

## ✨ Features

### 🎥 Video Streaming
- Stream videos directly from your local machine
- Download videos through the web interface
- Fast and lightweight PHP server

### 🌍 Global Access

Using **Cloudflare Tunnel**, your local server becomes accessible from anywhere without:

- Port forwarding
- Public IP configuration
- Router setup

### 📱 QR Code Generator

Instead of sharing long Cloudflare URLs, DWatch automatically generates a QR code.

Users can:

- Scan the QR code with a smartphone
- Open the application directly in a browser
- Copy the URL instantly

### ⚡ Lightweight

- No complex installation
- Runs using PHP's built-in web server
- Easy to start and stop

---

# 🚀 How It Works

```
Local Video Files
        │
        ▼
PHP Local Server
 (localhost:8000)
        │
        ▼
Cloudflare Tunnel
        │
        ▼
Public Internet
        │
        ▼
QR Code Generator
        │
        ▼
Users Scan & Access
```

---

# 🛠️ Technologies Used

- PHP
- HTML
- CSS
- JavaScript
- Cloudflare Tunnel
- QR Code Generator

---

# ▶️ Getting Started

### 1. Start the PHP Server

```bash
php -S localhost:8000
```

---

### 2. Expose the Server to the Internet

```bash
cloudflared tunnel --url http://localhost:8000
```

Cloudflare will generate a temporary public URL similar to:

```
https://random-name.trycloudflare.com
```

---

### 3. Generate a QR Code

Paste the generated Cloudflare URL into the built-in QR Code Generator.

Users can scan the QR code to:

- Open the application instantly
- Access the streaming server
- Download videos

---

# 📂 Features

- Video Streaming
- Video Download
- Public URL Generation
- Cloudflare Tunnel Integration
- QR Code Sharing
- Mobile Friendly
- Lightweight Server
- Zero Router Configuration

---

# 💡 Use Cases

- Share videos with friends remotely
- Stream videos from a personal computer
- Temporary media sharing
- Classroom demonstrations
- Local media server
- Quick file sharing

---

# 📸 Screenshots

Add screenshots of:

- Terminal local serevr 
![alt text](image-5.png)
- CloudFlare tunneling
![alt text](image-6.png)
- Home Page
![alt text](image.png)
![alt text](image-1.png)
- Video Player
![alt text](image-2.png)
![alt text](image-9.png)
- QR Code Generator
![alt text](image-3.png)
![alt text](image-7.png)
- Streaming Interface
![alt text](image-4.png)
![alt text](image-8.png)


---

# 🔒 Security

DWatch uses **Cloudflare Tunnel** to securely expose the local server to the internet without opening router ports or revealing your public IP address.

---

# 📄 License

This project is intended for educational and personal learning purposes.