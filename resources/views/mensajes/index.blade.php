@extends('layouts.mensajes.app')
@section('content')

    <div class="flex h-screen">
        <!-- Sidebar de usuarios -->
        <div class="w-80 bg-white border-r border-gray-200 flex flex-col">
            <div class="p-4 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-800">Mensajes</h1>
                <div class="relative mt-3">
                    <input type="text" placeholder="Buscar conversaciones..." class="w-full px-3 py-2 bg-gray-100 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <svg class="w-4 h-4 absolute right-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Lista de chats -->
            <div class="flex-1 overflow-y-auto custom-scroll">
                <!-- Chat 1 -->
                <div class="chat-item p-3 border-b border-gray-100 flex items-center cursor-pointer hover:bg-gray-50 bg-blue-50">
                    <div class="relative">
                        <img src="https://placehold.co/40x40" alt="Foto de perfil de María López - mujer de pelo castaño sonriendo" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="flex justify-between items-center">
                            <h3 class="font-medium text-gray-900">María López</h3>
                            <span class="text-xs text-gray-500">10:45 AM</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-600 truncate max-w-xs">Claro que sí, podemos reunirnos mañana...</p>
                            <span class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs">2</span>
                        </div>
                    </div>
                </div>

                <!-- Chat 2 -->
                <div class="chat-item p-3 border-b border-gray-100 flex items-center cursor-pointer hover:bg-gray-50">
                    <div class="relative">
                        <img src="https://placehold.co/40x40" alt="Foto de perfil de Juan Martínez - hombre con barba y gafas" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-gray-400 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="flex justify-between items-center">
                            <h3 class="font-medium text-gray-900">Juan Martínez</h3>
                            <span class="text-xs text-gray-500">Ayer</span>
                        </div>
                        <p class="text-sm text-gray-600 truncate max-w-xs">Te envío los archivos del proyecto</p>
                    </div>
                </div>

                <!-- Chat 3 -->
                <div class="chat-item p-3 border-b border-gray-100 flex items-center cursor-pointer hover:bg-gray-50">
                    <div class="relative">
                        <img src="https://placehold.co/40x40" alt="Foto de perfil de Equipo de Desarrollo - icono de grupo" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="flex justify-between items-center">
                            <h3 class="font-medium text-gray-900">Equipo de Desarrollo</h3>
                            <span class="text-xs text-gray-500">Lun</span>
                        </div>
                        <p class="text-sm text-gray-600 truncate max-w-xs">Revisen los últimos cambios en el repositorio</p>
                    </div>
                </div>

                <!-- Chat 4 -->
                <div class="chat-item p-3 border-b border-gray-100 flex items-center cursor-pointer hover:bg-gray-50">
                    <div class="relative">
                        <img src="https://placehold.co/40x40" alt="Foto de perfil de Ana Rodríguez - mujer rubia con sonrisa profesional" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-gray-400 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="flex justify-between items-center">
                            <h3 class="font-medium text-gray-900">Ana Rodríguez</h3>
                            <span class="text-xs text-gray-500">Vie</span>
                        </div>
                        <p class="text-sm text-gray-600 truncate max-w-xs">Gracias por tu ayuda con el informe</p>
                    </div>
                </div>

                <!-- Chat 5 -->
                <div class="chat-item p-3 border-b border-gray-100 flex items-center cursor-pointer hover:bg-gray-50">
                    <div class="relative">
                        <img src="https://placehold.co/40x40" alt="Foto de perfil de Carlos Sánchez - hombre maduro con corbata" class="w-10 h-10 rounded-full object-cover">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="flex justify-between items-center">
                            <h3 class="font-medium text-gray-900">Carlos Sánchez</h3>
                            <span class="text-xs text-gray-500">Mié</span>
                        </div>
                        <p class="text-sm text-gray-600 truncate max-w-xs">Necesitamos coordinar la reunión del viernes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Área de chat principal -->
        <div class="flex-1 flex flex-col">
            <!-- Encabezado del chat -->
            <div class="bg-white p-4 border-b border-gray-200 flex items-center">
                <div class="flex items-center">
                    <img src="https://placehold.co/40x40" alt="Foto de perfil de María López - mujer de pelo castaño sonriendo" class="w-10 h-10 rounded-full object-cover">
                    <div class="ml-3">
                        <h2 class="font-bold text-gray-900">María López</h2>
                        <p class="text-xs text-gray-500">En línea</p>
                    </div>
                </div>
                <div class="ml-auto flex space-x-3">
                    <button class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mensajes del chat -->
            <div class="flex-1 p-4 overflow-y-auto custom-scroll bg-gray-50">
                <!-- Mensaje recibido -->
                <div class="flex mb-4 new-message">
                    <img src="https://placehold.co/32x32" alt="Foto de perfil de María López - miniatura" class="w-8 h-8 rounded-full self-end mr-2">
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-white p-3 rounded-lg rounded-tl-none shadow-sm">
                            <p class="text-gray-800">Hola! ¿Cómo estás? He revisado el documento que me enviaste y tengo algunas sugerencias.</p>
                        </div>
                        <span class="text-xs text-gray-500 mt-1">10:30 AM</span>
                    </div>
                </div>

                <!-- Mensaje enviado -->
                <div class="flex mb-4 justify-end new-message">
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-blue-500 text-white p-3 rounded-lg rounded-tr-none shadow-sm">
                            <p>¡Hola María! Bien, gracias. ¿Qué modificaciones sugieres?</p>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 text-right">10:32 AM</span>
                    </div>
                </div>

                <!-- Mensaje recibido -->
                <div class="flex mb-4 new-message">
                    <img src="https://placehold.co/32x32" alt="Foto de perfil de María López - miniatura" class="w-8 h-8 rounded-full self-end mr-2">
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-white p-3 rounded-lg rounded-tl-none shadow-sm">
                            <p class="text-gray-800">Principalmente en la estructura de los puntos 3 y 4. Creo que sería mejor reorganizarlos para mayor claridad.</p>
                        </div>
                        <span class="text-xs text-gray-500 mt-1">10:34 AM</span>
                    </div>
                </div>

                <!-- Mensaje enviado -->
                <div class="flex mb-4 justify-end new-message">
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-blue-500 text-white p-3 rounded-lg rounded-tr-none shadow-sm">
                            <p>Entiendo. ¿Podrías enviarme un ejemplo de cómo lo planteas?</p>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 text-right">10:36 AM</span>
                    </div>
                </div>

                <!-- Mensaje recibido con archivo -->
                <div class="flex mb-4 new-message">
                    <img src="https://placehold.co/32x32" alt="Foto de perfil de María López - miniatura" class="w-8 h-8 rounded-full self-end mr-2">
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-white p-3 rounded-lg rounded-tl-none shadow-sm">
                            <p class="text-gray-800 mb-2">Claro, aquí te dejo un archivo con mis sugerencias:</p>
                            <div class="border border-gray-200 rounded-lg p-2 flex items-center">
                                <div class="bg-gray-100 p-2 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Sugerencias_documento_v2.docx</p>
                                    <p class="text-xs text-gray-500">548 KB</p>
                                </div>
                                <button class="text-blue-500 hover:text-blue-700 text-sm font-medium">Descargar</button>
                            </div>
                        </div>
                        <span class="text-xs text-gray-500 mt-1">10:38 AM</span>
                    </div>
                </div>

                <!-- Mensaje enviado -->
                <div class="flex mb-4 justify-end new-message">
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-blue-500 text-white p-3 rounded-lg rounded-tr-none shadow-sm">
                            <p>¡Perfecto! Lo revisaré y te comento.</p>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 text-right">10:40 AM</span>
                    </div>
                </div>
            </div>

            <!-- Área para escribir mensajes -->
            <div class="bg-white p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <button class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 rounded-full mr-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                        </svg>
                    </button>
                    <div class="flex-1 relative">
                        <input type="text" placeholder="Escribe un mensaje..." class="message-input w-full px-4 py-2 bg-gray-100 rounded-full focus:outline-none">
                        <button class="absolute right-3 top-1.5 text-gray-500 hover:text-blue-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </button>
                    </div>
                    <button class="w-10 h-10 flex items-center justify-center bg-blue-500 text-white rounded-full ml-2 hover:bg-blue-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Manejar el envío del mensaje
        const messageInput = document.querySelector('.message-input');
        const messagesContainer = document.querySelector('.custom-scroll');

        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && messageInput.value.trim() !== '') {
                // Crear el nuevo mensaje
                const newMessage = document.createElement('div');
                newMessage.className = 'flex mb-4 justify-end new-message';
                newMessage.innerHTML = `
                    <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                        <div class="bg-blue-500 text-white p-3 rounded-lg rounded-tr-none shadow-sm">
                            <p>${messageInput.value}</p>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 text-right">Ahora</span>
                    </div>
                `;

                // Agregar el mensaje al contenedor
                messagesContainer.appendChild(newMessage);

                // Limpiar el input
                messageInput.value = '';

                // Hacer scroll al último mensaje
                messagesContainer.scrollTop = messagesContainer.scrollHeight;

                // Simular respuesta después de 1 segundo
                setTimeout(() => {
                    const replyMessage = document.createElement('div');
                    replyMessage.className = 'flex mb-4 new-message';
                    replyMessage.innerHTML = `
                        <img src="https://placehold.co/32x32" alt="Foto de perfil de María López - miniatura" class="w-8 h-8 rounded-full self-end mr-2">
                        <div class="flex flex-col max-w-xs md:max-w-md lg:max-w-lg">
                            <div class="bg-white p-3 rounded-lg rounded-tl-none shadow-sm">
                                <p class="text-gray-800">Gracias por tu mensaje. Te responderé en cuanto pueda.</p>
                            </div>
                            <span class="text-xs text-gray-500 mt-1">Ahora</span>
                        </div>
                    `;

                    messagesContainer.appendChild(replyMessage);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }, 1000);
            }
        });

        // Manejar clics en los chats del sidebar
        document.querySelectorAll('.chat-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remover la clase de activo de todos los chats
                document.querySelectorAll('.chat-item').forEach(chat => {
                    chat.classList.remove('bg-blue-50');
                });

                // Agregar la clase de activo al chat seleccionado
                this.classList.add('bg-blue-50');

                // Aquí cambiaría el contenido del chat según el usuario seleccionado
                // En una implementación real, esto haría una petición para cargar los mensajes
            });
        });

        // Hacer scroll al final de los mensajes al cargar
        window.addEventListener('DOMContentLoaded', () => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        });
    </script>


@endsection
