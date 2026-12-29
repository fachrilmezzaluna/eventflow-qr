const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const Redis = require('ioredis');
const cors = require('cors');

const app = express();
app.use(cors());

const server = http.createServer(app);

// Izinkan browser dari server Laravel (http://127.0.0.1:8000) terhubung ke Socket.io
const io = new Server(server, {
    cors: {
        origin: '*',
        methods: ['GET', 'POST']
    }
});

// Koneksi ke Redis sebagai Subscriber (pendengar walkie-talkie)
const redisSubscriber = new Redis({
    host: '127.0.0.1',
    port: 6379
});

// Dengarkan channel 'ticket-checked-in' yang dikirim dari Laravel
redisSubscriber.subscribe('ticket-checked-in', (err, count) => {
    if (err) {
        console.error('Gagal subscribe ke Redis:', err);
    } else {
        console.log(`Siap mendengarkan ${count} channel Redis (ticket-checked-in)`);
    }
});

// Saat Laravel mengirim pesan ke Redis, teruskan ke semua browser yang terhubung!
redisSubscriber.on('message', (channel, message) => {
    if (channel === 'ticket-checked-in') {
        const data = JSON.parse(message);
        console.log('Check-in diterima dari Laravel:', data);

        // Broadcast ke browser menggunakan Socket.io
        io.emit('ticket:checked-in', data);
    }
});

io.on('connection', (socket) => {
    console.log('Browser terhubung ke Socket.io:', socket.id);

    socket.on('disconnect', () => {
        console.log('Browser terputus:', socket.id);
    });
});

const PORT = 3000;
server.listen(PORT, () => {
    console.log(`Server Real-Time Node.js berjalan di http://localhost:${PORT}`);
});