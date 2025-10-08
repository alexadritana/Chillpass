// Variables globales del chatbot
let chatbotOpen = false;
let currentTab = 'chat';
let uploadedDocuments = [];
let chatHistory = [];

// Inicialización del chatbot
document.addEventListener('DOMContentLoaded', function() {
    initializeChatbot();
});

// Función para inicializar el chatbot
function initializeChatbot() {
    // Event listeners para tabs
    document.querySelectorAll('.chatbot-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const tabName = this.dataset.tab;
            switchTab(tabName);
        });
    });

    // Event listeners para drag and drop
    const uploadZone = document.getElementById('uploadZone');
    if (uploadZone) {
        uploadZone.addEventListener('dragover', handleDragOver);
        uploadZone.addEventListener('dragleave', handleDragLeave);
        uploadZone.addEventListener('drop', handleDrop);
    }

    // Event listener para input de archivos
    const fileInput = document.getElementById('fileInput');
    if (fileInput) {
        fileInput.addEventListener('change', handleFileSelect);
    }

    // Mostrar documentos existentes si los hay
    updateDocumentsList();
}

// Función para alternar el chatbot
function toggleChatbot() {
    const widget = document.getElementById('chatbotWidget');
    const toggle = document.querySelector('.chatbot-toggle');
    
    if (chatbotOpen) {
        widget.style.display = 'none';
        toggle.innerHTML = '<img src="../img/5.jpg" alt="Chatbot" style="width: 30px; height: 30px; border-radius: 50%;">';
        chatbotOpen = false;
    } else {
        widget.style.display = 'flex';
        toggle.innerHTML = '<i class="fas fa-times"></i>';
        chatbotOpen = true;
    }
}

// Función para cambiar de tab
function switchTab(tabName) {
    // Actualizar botones
    document.querySelectorAll('.chatbot-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
    
    // Actualizar contenido
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    document.getElementById(tabName + 'Tab').classList.add('active');
    
    currentTab = tabName;
}

// Función para enviar mensaje
function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (message) {
        addMessage('user', message);
        input.value = '';
        processMessage(message);
    }
}

// Función para manejar Enter
function handleKeyPress(event) {
    if (event.key === 'Enter') {
        sendMessage();
    }
}

// Función para enviar mensaje rápido
function sendQuickMessage(message) {
    addMessage('user', message);
    processMessage(message);
}

// Función para agregar mensaje al chat
function addMessage(sender, message) {
    const messagesContainer = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}`;
    
    const avatar = document.createElement('div');
    avatar.className = 'message-avatar';
    avatar.innerHTML = sender === 'user' ? '<i class="fas fa-user"></i>' : '<i class="fas fa-robot"></i>';
    
    const bubble = document.createElement('div');
    bubble.className = 'message-bubble';
    bubble.innerHTML = message;
    
    messageDiv.appendChild(avatar);
    messageDiv.appendChild(bubble);
    messagesContainer.appendChild(messageDiv);
    
    // Scroll hacia abajo
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    
    // Guardar en historial
    chatHistory.push({sender, message, timestamp: new Date()});
}

// Función para mostrar indicador de escritura
function showTypingIndicator() {
    const messagesContainer = document.getElementById('chatMessages');
    const typingDiv = document.createElement('div');
    typingDiv.className = 'typing-indicator';
    typingDiv.id = 'typingIndicator';
    typingDiv.innerHTML = `
        <div class="typing-dots">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>
    `;
    messagesContainer.appendChild(typingDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

// Función para remover indicador de escritura
function removeTypingIndicator() {
    const typingIndicator = document.getElementById('typingIndicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

// Función para procesar mensajes
function processMessage(message) {
    showTypingIndicator();
    
    // Simular tiempo de procesamiento
    setTimeout(() => {
        removeTypingIndicator();
        
        const lowerMessage = message.toLowerCase();
        let response = '';
        
        if (lowerMessage.includes('resumen')) {
            response = generateSummaryResponse(message);
        } else if (lowerMessage.includes('preguntas') || lowerMessage.includes('quiz')) {
            response = generateQuizResponse(message);
        } else if (lowerMessage.includes('explicar') || lowerMessage.includes('tema')) {
            response = generateExplanationResponse(message);
        } else if (lowerMessage.includes('hola') || lowerMessage.includes('saludo')) {
            response = '¡Hola! Estoy aquí para ayudarte con tus estudios. Puedes pedirme que cree resúmenes, genere preguntas de práctica, o explique temas específicos. ¿En qué materia te gustaría trabajar?';
        } else {
            response = getContextualResponse(message);
        }
        
        addMessage('bot', response);
    }, 1500);
}

// Función para generar respuesta de resumen
function generateSummaryResponse(message) {
    if (uploadedDocuments.length === 0) {
        return 'Para crear un resumen, primero necesito que subas algunos documentos. Ve a la pestaña "Documentos" y carga tus materiales de estudio.';
    }
    
    return `📋 **Resumen Generado**

Basándome en tus documentos subidos, aquí tienes un resumen de los puntos clave:

**Tema Principal:** Fundamentos de la materia
• Conceptos esenciales y definiciones importantes
• Teorías y principios fundamentales
• Aplicaciones prácticas y ejemplos

**Puntos Clave:**
• Definición clara de términos técnicos
• Relaciones entre conceptos
• Metodologías y procesos
• Conclusiones importantes

¿Te gustaría que profundice en algún punto específico o que genere preguntas de práctica sobre este tema?`;
}

// Función para generar respuesta de quiz
function generateQuizResponse(message) {
    if (uploadedDocuments.length === 0) {
        return 'Para generar preguntas de práctica, necesito que subas algunos documentos primero. Ve a la pestaña "Documentos" y carga tus materiales de estudio.';
    }
    
    const quizHtml = `
        <div class="quiz-container">
            <div class="quiz-question">
                📝 **Pregunta de Práctica**<br><br>
                ¿Cuál es el concepto fundamental que se explica en el documento "${uploadedDocuments[0].name}"?
            </div>
            <div class="quiz-options">
                <div class="quiz-option" onclick="selectQuizOption(this, false)">
                    A) Definición básica del tema
                </div>
                <div class="quiz-option" onclick="selectQuizOption(this, true)">
                    B) Aplicación práctica de los conceptos
                </div>
                <div class="quiz-option" onclick="selectQuizOption(this, false)">
                    C) Historia del desarrollo teórico
                </div>
                <div class="quiz-option" onclick="selectQuizOption(this, false)">
                    D) Metodología de investigación
                </div>
            </div>
        </div>
        
        <p>Selecciona la respuesta correcta. ¿Quieres más preguntas de práctica?</p>
    `;
    
    return quizHtml;
}

// Función para generar respuesta de explicación
function generateExplanationResponse(message) {
    const topics = [
        {
            keyword: ['matematicas', 'algebra', 'ecuaciones'],
            response: `🔢 **Explicación de Matemáticas**

Las ecuaciones son expresiones matemáticas que establecen la igualdad entre dos expresiones. Para resolverlas:

1. **Identifica las variables** - ¿Qué necesitas encontrar?
2. **Aplica operaciones inversas** - Suma/resta, multiplicación/división
3. **Mantén el equilibrio** - Lo que hagas a un lado, hazlo al otro
4. **Verifica tu respuesta** - Sustituye el valor encontrado

**Ejemplo:** Si tienes 2x + 5 = 15
- Resta 5 de ambos lados: 2x = 10
- Divide entre 2: x = 5`
        },
        {
            keyword: ['fisica', 'fuerza', 'movimiento'],
            response: `⚡ **Explicación de Física**

La física estudia el movimiento y las fuerzas. Conceptos clave:

1. **Velocidad** - Cambio de posición en el tiempo
2. **Aceleración** - Cambio de velocidad en el tiempo
3. **Fuerza** - Causa que produce aceleración (F = ma)
4. **Energía** - Capacidad para realizar trabajo

**Leyes de Newton:**
- 1ª: Un objeto en reposo permanece en reposo
- 2ª: F = ma (Fuerza = masa × aceleración)
- 3ª: Toda acción tiene una reacción igual y opuesta`
        },
        {
            keyword: ['historia', 'fechas', 'eventos'],
            response: `📚 **Explicación de Historia**

Para estudiar historia efectivamente:

1. **Cronología** - Ordena los eventos en el tiempo
2. **Causas y consecuencias** - ¿Por qué ocurrió? ¿Qué pasó después?
3. **Contexto** - Situación política, social y económica
4. **Personajes clave** - Quiénes fueron los protagonistas

**Técnicas de estudio:**
- Líneas de tiempo
- Mapas conceptuales
- Análisis de fuentes primarias
- Comparación entre periodos`
        }
    ];
    
    const lowerMessage = message.toLowerCase();
    const matchedTopic = topics.find(topic => 
        topic.keyword.some(keyword => lowerMessage.includes(keyword))
    );
    
    if (matchedTopic) {
        return matchedTopic.response;
    }
    
    return `💡 **Explicación General**

Me gustaría ayudarte a explicar ese tema. Para darte una explicación más específica, puedes:

1. **Subir documentos** relacionados con el tema
2. **Ser más específico** sobre qué aspecto te interesa
3. **Mencionar la materia** (matemáticas, física, historia, etc.)

**Ejemplo de preguntas específicas:**
- "Explica las ecuaciones cuadráticas"
- "¿Cómo funcionan las fuerzas en física?"
- "Explica la Revolución Industrial"

¿Sobre qué materia específica te gustaría que te ayude?`;
}

// Función para respuesta contextual
function getContextualResponse(message) {
    const responses = [
        'Entiendo tu pregunta. Basándome en los documentos que has subido, puedo ayudarte con información específica sobre ese tema.',
        'Es una pregunta interesante. ¿Podrías ser más específico sobre qué aspecto te gustaría que explique?',
        'Para darte una respuesta más precisa, me ayudaría saber en qué materia o contexto estás trabajando.',
        'Puedo ayudarte con eso. ¿Te gustaría que genere un resumen, preguntas de práctica, o una explicación detallada?'
    ];
    
    return responses[Math.floor(Math.random() * responses.length)];
}

// Función para seleccionar opción de quiz
function selectQuizOption(element, isCorrect) {
    // Deshabilitar todas las opciones
    const options = element.parentElement.querySelectorAll('.quiz-option');
    options.forEach(option => {
        option.style.pointerEvents = 'none';
        if (option === element) {
            option.classList.add(isCorrect ? 'correct' : 'incorrect');
        } else if (option.onclick.toString().includes('true')) {
            option.classList.add('correct');
        }
    });
    
    // Mostrar mensaje de resultado
    setTimeout(() => {
        const resultMessage = isCorrect ? 
            '¡Correcto! 🎉 Excelente comprensión del tema.' : 
            'Incorrecto. 😅 Pero no te preocupes, sigue practicando.';
        
        addMessage('bot', resultMessage + ' ¿Quieres intentar otra pregunta?');
    }, 1500);
}

// Funciones para manejo de archivos
function handleDragOver(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.add('dragover');
}

function handleDragLeave(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('dragover');
}

function handleDrop(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    processFiles(files);
}

function handleFileSelect(e) {
    const files = e.target.files;
    processFiles(files);
}

function processFiles(files) {
    Array.from(files).forEach(file => {
        if (validateFile(file)) {
            uploadDocument(file);
        }
    });
}

function validateFile(file) {
    const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'];
    const maxSize = 10 * 1024 * 1024; // 10MB
    
    if (!allowedTypes.includes(file.type)) {
        showAlert('Tipo de archivo no soportado. Solo se permiten: PDF, DOC, DOCX, TXT', 'error');
        return false;
    }
    
    if (file.size > maxSize) {
        showAlert('El archivo es demasiado grande. Tamaño máximo: 10MB', 'error');
        return false;
    }
    
    return true;
}

function uploadDocument(file) {
    const document = {
        id: Date.now(),
        name: file.name,
        size: file.size,
        type: file.type,
        uploadDate: new Date(),
        content: null // En una implementación real, aquí se procesaría el contenido
    };
    
    uploadedDocuments.push(document);
    updateDocumentsList();
    
    // Simular procesamiento
    setTimeout(() => {
        showAlert(`Documento "${file.name}" subido correctamente`, 'success');
        
        // Cambiar al tab de chat y enviar mensaje
        switchTab('chat');
        addMessage('bot', `📄 He procesado el documento "${file.name}". Ahora puedo ayudarte a crear resúmenes, generar preguntas de práctica o explicar los conceptos que contiene. ¿Qué te gustaría hacer?`);
    }, 1000);
}

function updateDocumentsList() {
    const documentsList = document.getElementById('documentsList');
    
    if (uploadedDocuments.length === 0) {
        documentsList.innerHTML = '<p style="text-align: center; color: #6c757d; margin-top: 20px;">No hay documentos subidos</p>';
        return;
    }
    
    documentsList.innerHTML = uploadedDocuments.map(doc => `
        <div class="document-item">
            <div class="document-info">
                <i class="fas fa-file-${getFileIcon(doc.type)}"></i>
                <div>
                    <div class="document-name">${doc.name}</div>
                    <div class="document-size">${formatFileSize(doc.size)}</div>
                </div>
            </div>
            <div class="document-actions">
                <button onclick="analyzeDocument(${doc.id})" title="Analizar">
                    <i class="fas fa-search"></i>
                </button>
                <button onclick="removeDocument(${doc.id})" title="Eliminar">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `).join('');
}

function getFileIcon(type) {
    const icons = {
        'application/pdf': 'pdf',
        'application/msword': 'word',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'word',
        'text/plain': 'alt'
    };
    return icons[type] || 'file';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function analyzeDocument(docId) {
    const document = uploadedDocuments.find(doc => doc.id === docId);
    if (document) {
        switchTab('chat');
        addMessage('bot', `🔍 **Análisis del documento "${document.name}"**

**Información general:**
• Tipo: ${document.type}
• Tamaño: ${formatFileSize(document.size)}
• Fecha de subida: ${document.uploadDate.toLocaleDateString()}

**Contenido detectado:**
• Texto procesado y listo para generar resúmenes
• Conceptos clave identificados
• Estructura del documento analizada

**Acciones disponibles:**
• Generar resumen automático
• Crear preguntas de práctica
• Explicar conceptos específicos

¿Qué te gustaría hacer con este documento?`);
    }
}

function removeDocument(docId) {
    const index = uploadedDocuments.findIndex(doc => doc.id === docId);
    if (index > -1) {
        const document = uploadedDocuments[index];
        uploadedDocuments.splice(index, 1);
        updateDocumentsList();
        showAlert(`Documento "${document.name}" eliminado`, 'info');
    }
}

// Funciones de utilidad del chat
function clearChat() {
    if (chatHistory.length === 0) {
        showAlert('No hay mensajes para limpiar', 'info');
        return;
    }
    
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Se eliminará todo el historial de chat",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, limpiar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const messagesContainer = document.getElementById('chatMessages');
            messagesContainer.innerHTML = `
                <div class="message bot">
                    <div class="message-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="message-bubble">
                        ¡Hola! Soy tu asistente de estudio. Puedes subir documentos y sílabos, y yo te ayudaré a estudiar generando resúmenes, preguntas de práctica y más. ¿En qué te puedo ayudar hoy?
                    </div>
                </div>
            `;
            chatHistory = [];
            showAlert('Chat limpiado correctamente', 'success');
        }
    });
}

function exportChat() {
    if (chatHistory.length === 0) {
        showAlert('No hay mensajes para exportar', 'info');
        return;
    }
    
    const exportData = {
        exportDate: new Date().toISOString(),
        totalMessages: chatHistory.length,
        messages: chatHistory.map(msg => ({
            sender: msg.sender,
            message: msg.message,
            timestamp: msg.timestamp.toISOString()
        }))
    };
    
    const dataStr = JSON.stringify(exportData, null, 2);
    const dataBlob = new Blob([dataStr], {type: 'application/json'});
    
    const link = document.createElement('a');
    link.href = URL.createObjectURL(dataBlob);
    link.download = `chat_export_${new Date().toISOString().split('T')[0]}.json`;
    link.click();
    
    showAlert('Conversación exportada correctamente', 'success');
}

// Función para mostrar alertas
function showAlert(message, type = 'info') {
    const icons = {
        success: 'success',
        error: 'error',
        warning: 'warning',
        info: 'info'
    };
    
    Swal.fire({
        title: type === 'error' ? 'Error' : type === 'success' ? 'Éxito' : 'Información',
        text: message,
        icon: icons[type],
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}