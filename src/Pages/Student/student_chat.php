<?php 
include '../../Server/sessionChecker.php';
checkSession();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../Styles/student_chat.css">
</head>

<body>
    <div class="menuContainer">
        <div class="profileContainer">
            <img src="../../Assets/image/profiles/people.png" alt="Not Available"> Jharold Padayao
        </div>
        <div class="menu">
            <button class="menuButton" onclick="window.location.href='student_home.php'">
                home
            </button>
            <button class="menuButton">
                Chats
            </button>
            <button class="menuButton">
                Session History
            </button>
        </div>
        <div class="extras">
            V1.0.0
        </div>
    </div>
    <div class="displayContainer">
        <div class="topBar">
            <div class="leftContent">
                <h3>Pair To Pair Tutor</h3>
            </div>
            <div class="rightContent">
                <button onClick="logout()">Logout</button>
            </div>
        </div>
        <div class="contentContainer">
            <div id="chatProfileCOntainer">

            </div>
            <div class="chatContent">
                <div id="chatContainer">

                </div>
                <form id="sendContainer">
                    <textarea name="message" id="message" placeholder="Send Message..."></textarea>
                    <button>Send</button>
                </form>
            </div>
        </div>
    </div>
    <script type="module">
        import { users, chatsInfo } from '../../Scripts/data.js';

        let chats = {};
        let currentChat = null;

        document.getElementById('sendContainer').addEventListener('submit', (e) => {
            e.preventDefault();
            console.log(currentChat, "THIS IS FROM THE SEND CHAT");


            if (currentChat === null) {
                return;
            }

            const formData = new FormData(e.target);
            formData.append("send", currentChat);
            fetch('../../Server/addMessage.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    document.getElementById('message').value = ' ';
                    reloadChat();
                    loadChat();
                    setTimeout(() => {
                        filterChat(currentChat);
                    }, 200);
                })
        })

        window.logout = function () {
            const formData = new FormData(this);
            fetch('../../Server/logout.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    console.log("Logged Out");
                    Swal.fire({
                        title: "Logged Out Successfuly!",
                        icon: "success",
                    });
                    setTimeout(() => {
                        window.location.href = "";
                    }, 600);
                })
        }

        function loadChat() {
            chats = {};
            chatsInfo.forEach(c => {
                const key = `${c.sender_id}-${c.receiver_id}`; // unique key per sender-receiver
                if (!chats[key]) {
                    chats[key] = {
                        sender_id: c.sender_id,
                        receiver_id: c.receiver_id,
                        messages: []
                    };
                }
                chats[key].messages.push({ message: c.message, timestamp: c.timestamp, sender: c.sender_id });
            });
            console.log(chats, "THIS IS FROM LOAD CHAT");

        }

        function loadUsers() {
            const profileContainer = document.getElementById('chatProfileCOntainer');
            profileContainer.innerHTML = "";

            // filter users involved in chats
            const uniqueUsers = [...new Set(
                chatsInfo.flatMap(c => [Number(c.sender_id), Number(c.receiver_id)])
            )];
            const currentUserId = Number(<?php echo json_encode($_SESSION['user_id']); ?>);
            let index = uniqueUsers.indexOf(currentUserId);
            if (index !== -1) {
                uniqueUsers.splice(index, 1); // remove only one item
            }


            const filterUser = users.filter(u => uniqueUsers.includes(u.id));


            if (filterUser.length !== 0) {
                filterUser.forEach(u => {
                    profileContainer.innerHTML += `
                <div class="profile" onclick="filterChat('${u.id}')">
                    <img src="../../Assets/image/profiles/people.png" alt="">
                    <span>${u.name}</span>
                    <span>${u.subject}</span>
                </div>`;
                });
            }

            loadChat();
        }

        window.filterChat = function (value) {
            const userId = Number(value);
            const currentUserId = Number(<?php echo json_encode($_SESSION['user_id']); ?>);

            currentChat = userId;
            console.log(currentChat, "THIS IS FROM FILTERCHAT");


            // Convert chats object to array
            const chatArray = Object.values(chats);

            // Filter for chats where both IDs are involved
            const filterChats = chatArray.filter(c =>
                (c.sender_id === currentUserId && c.receiver_id === userId) ||
                (c.receiver_id === currentUserId && c.sender_id === userId)
            );

            // Combine all messages from both directions
            let allMessages = [];
            filterChats.forEach(f => {
                allMessages = allMessages.concat(f.messages);
            });


            if (allMessages.length > 0) {
                showChat(allMessages); // since each pair has one object
            } else {
                console.log("No chat found between these users.");
            }
        }

        function showChat(messages) {
            const chatContainer = document.getElementById('chatContainer');
            chatContainer.innerHTML = " ";

            // Sort messages by date
            messages.sort((a, b) => new Date(a.timestamp) - new Date(b.timestamp));

            messages.forEach(msg => {
                const div = document.createElement('div');
                div.className = msg.sender === <?php echo json_encode($_SESSION['user_id']); ?> ? 'sent' : 'received';
                div.textContent = msg.message;
                chatContainer.appendChild(div);
            });
        }

        window.reloadChat = function () {
            console.log("Test", "THIS IS FROM RELOAD CHAT");

            const formData = new FormData(this);
            fetch('../../Server/fetchUser.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.length !== 0) {
                        users.length = 0;
                        users.push(...data);
                        fetch('../../Server/fetchChat.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.length !== 0) {
                                    chatsInfo.length = 0;
                                    chatsInfo.push(...data);
                                    loadUsers();
                                } else {
                                    console.log("No Data Available");
                                }
                            })

                    } else {
                        console.log("No Available Data");
                    }
                })
        }

        function refreshCurrentChat() {
            reloadChat();
            loadChat();
            if (currentChat !== null) {
                setTimeout(() => {
                    filterChat(currentChat);
                }, 200);
            }
        }

        window.onload = function () {
            reloadChat(); // initial load
            setInterval(refreshCurrentChat, 3000); // reload every 3 seconds
        };
    </script>
</body>

</html>