document.addEventListener('DOMContentLoaded', () => {
    const postModal = document.getElementById('postModal');
    const openPostBtn = document.getElementById('openPostBtn');
    const orderSelect = document.getElementById('orderSelect');
    const postsGrid = document.getElementById('postsGrid');

    // Abrir modal
    function openModal(modal) { if(modal) modal.style.display = 'flex'; }
    function closeModalById(id) { const m = document.getElementById(id); if(m) m.style.display = 'none'; }
    if(openPostBtn) openPostBtn.addEventListener('click', () => openModal(postModal));
    window.closeModal = closeModalById;

    // Cargar posts
    async function loadPosts() {
        const order = orderSelect ? orderSelect.value : 'recent';
        try {
            const res = await fetch(`actions/fetch_posts.php?order=${order}`, { credentials:'include' });
            if(!res.ok) throw new Error(res.statusText);
            const html = await res.text();
            postsGrid.innerHTML = html;
            attachPostHandlers();
        } catch(e) {
            console.error('Error al cargar posts:', e);
        }
    }

    if(orderSelect) orderSelect.addEventListener('change', loadPosts);
    loadPosts();

    // Asociar handlers a cada post cargado
    function attachPostHandlers() {
        document.querySelectorAll('.like-btn').forEach(btn=>{
            btn.onclick = async () => {
                const id = btn.dataset.id;
                const fd = new FormData();
                fd.append('post_id', id);
                try {
                    const res = await fetch('actions/like_post.php', { method:'POST', body:fd, credentials:'include' });
                    if(!res.ok) throw new Error('Error al dar Me Gusta');
                    const data = await res.json();
                    if(data.ok) {
                        const cnt = document.querySelector(`.likes-count[data-id="${id}"]`);
                        if(cnt) cnt.textContent = `${data.likes} ❤`;
                    
                        btn.textContent = data.liked ? 'No me gusta' : 'Me gusta';
                    } else {
                        alert(data.message || 'No se pudo dar like.');
                    }
                } catch(err) { alert(err.message); }
            };
        });

        // Edición
        document.querySelectorAll('.edit-btn').forEach(btn=>{
            btn.onclick = () => {
                const id = btn.dataset.id;
                const card = document.querySelector(`.post-card[data-id="${id}"]`);
                const body = card.querySelector('.post-body').textContent.trim();
                document.getElementById('editPostId').value = id;
                document.getElementById('editPostContent').value = body;
                openModal(document.getElementById('editPostModal'));
            };
        });

        // Eliminación
        document.querySelectorAll('.delete-btn').forEach(btn=>{
            btn.onclick = () => {
                const id = btn.dataset.id;
                window.postToDeleteId = id;
                openModal(document.getElementById('deletePostModal'));
            };
        });
    }

    // Confirmar eliminación
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if(confirmDeleteBtn) confirmDeleteBtn.onclick = async () => {
        if(!window.postToDeleteId) return;
        const fd = new FormData(); 
        fd.append('post_id', window.postToDeleteId);
        try {
            const res = await fetch('actions/delete_post.php', { method:'POST', body:fd, credentials:'include' });
            if(res.status===204 || res.ok) {
                loadPosts();
                closeModalById('deletePostModal');
            } else throw new Error('No se pudo eliminar');
        } catch(err) { alert(err.message); }
    };
});

function showAlert(message, type='success', duration=3000) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert ${type}`;
    alertDiv.textContent = message;

    // Añadir al body o dentro de auth-card
    const container = document.querySelector('.auth-card') || document.body;
    container.appendChild(alertDiv);

    // Forzar animación
    setTimeout(() => alertDiv.classList.add('show'), 10);

    // Ocultar después de duration ms
    setTimeout(() => {
        alertDiv.classList.remove('show');
        setTimeout(() => alertDiv.remove(), 400); // Espera la transición
    }, duration);
}

// Ejemplo de uso
// showAlert("Inicio de sesión exitoso", "success");
// showAlert("Error de contraseña", "error");
    