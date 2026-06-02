<x-app-layout>

<style>
body{
    background:#f5f7fb;
}

.chat-wrapper{
    display:flex;
    gap:20px;
    min-height:85vh;
}

.sidebar{
    width:300px;
}

.chat-content{
    flex:1;
}

.sidebar-card,
.chat-card{
    border:none;
    border-radius:20px;
    background:#fff;
    box-shadow:0 5px 25px rgba(0,0,0,.08);
}

.user-item{
    display:flex;
    align-items:center;
    padding:12px;
    border-radius:12px;
    margin-bottom:10px;
    transition:.3s;
}

.user-item:hover{
    background:#f3f0ff;
}

.avatar{
    width:50px;
    height:50px;
    border-radius:50%;
    background:#8b5cf6;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    font-weight:bold;
}

.user-info{
    margin-left:12px;
}

.online-dot{
    color:#22c55e;
    font-size:14px;
}

.chat-header{
    display:flex;
    align-items:center;
    padding:20px;
    border-bottom:1px solid #eee;
}

.chat-box{
    height:500px;
    overflow-y:auto;
    padding:20px;
    background:#fafafa;
}

.sender{
    text-align:right;
    margin-bottom:15px;
}

.receiver{
    text-align:left;
    margin-bottom:15px;
}

.bubble{
    display:inline-block;
    padding:12px 18px;
    border-radius:18px;
    max-width:70%;
    margin-top:5px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.sender .bubble{
    background:#8b5cf6;
    color:white;
}

.receiver .bubble{
    background:white;
    border:1px solid #ddd;
}

.chat-footer{
    padding:15px;
    border-top:1px solid #eee;
}

.empty-chat{
    text-align:center;
    color:#999;
    margin-top:150px;
}

/* FORM CHAT */
.message-form{
    display:flex;
    align-items:center;
    gap:15px;
    width:100%;
}

.receiver-select{
    width:180px;
    height:50px;
    border:1px solid #d1d5db;
    border-radius:30px;
    padding:0 15px;
    outline:none;
}

.message-input{
    flex:1;
    height:50px;
    border:1px solid #d1d5db;
    border-radius:30px;
    padding:0 20px;
    outline:none;
}

.send-btn{
    height:50px;
    padding:0 25px;
    border:none;
    border-radius:30px;
    background:#8b5cf6;
    color:white;
    font-weight:600;
    cursor:pointer;
}

.send-btn:hover{
    background:#7c3aed;
}

@media(max-width:768px){

    .chat-wrapper{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
    }

    .message-form{
        flex-direction:column;
    }

    .receiver-select,
    .message-input,
    .send-btn{
        width:100%;
    }

}
</style>

<div class="container-fluid py-4">

    <div class="chat-wrapper">

        <!-- SIDEBAR -->
        <div class="sidebar">

            <div class="card sidebar-card">

                <div class="card-body">

                    <h3 class="fw-bold text-primary mb-4">
                        💬 Chat App
                    </h3>

                    <h6 class="text-muted mb-3">
                        User Online
                    </h6>

                    @foreach($users as $user)

                        <div class="user-item">

                            <div class="avatar">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>

                            <div class="user-info">

                                <strong>
                                    {{ $user->name }}
                                </strong>

                                <br>

                                <small class="online-dot">
                                    ● Online
                                </small>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        <!-- CHAT AREA -->
        <div class="chat-content">

            <div class="card chat-card">

                <!-- HEADER -->
                <div class="chat-header">

                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>

                    <div class="user-info">

                        <h5 class="mb-0">
                            Realtime Chat
                        </h5>

                        <small class="online-dot">
                            ● Online
                        </small>

                    </div>

                </div>

                <!-- CHAT BOX -->
                <div id="chat-box" class="chat-box">

                    @forelse($messages as $message)

                        @if($message->sender_id == auth()->id())

                            <div class="sender">

                                <small class="text-muted">
                                    Anda
                                </small>

                                <br>

                                <div class="bubble">
                                    {{ $message->message }}
                                </div>

                            </div>

                        @else

                            <div class="receiver">

                                <small class="text-muted">
                                    User {{ $message->sender_id }}
                                </small>

                                <br>

                                <div class="bubble">
                                    {{ $message->message }}
                                </div>

                            </div>

                        @endif

                    @empty

                        <div class="empty-chat">
                            Belum ada pesan
                        </div>

                    @endforelse

                </div>

                <!-- FORM CHAT -->
                <div class="chat-footer">

                    <form action="{{ route('send.message') }}" method="POST">

                        @csrf

                        <div class="message-form">

                            <select
                                name="receiver_id"
                                class="receiver-select"
                                required>

                                <option value="">
                                    Pilih User
                                </option>

                                @foreach($users as $user)

                                    <option value="{{ $user->id }}">
                                        {{ $user->name }}
                                    </option>

                                @endforeach

                            </select>

                            <input
                                type="text"
                                name="message"
                                class="message-input"
                                placeholder="Ketik pesan..."
                                required>

                            <button
                                type="submit"
                                class="send-btn">

                                🚀 Kirim

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
let chatBox = document.getElementById('chat-box');

if(chatBox){
    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>

</x-app-layout>