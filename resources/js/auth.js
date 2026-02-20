document.getElementById('loginForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    const response = await fetch('http://localhost:8000/api/login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ email, password })
    });

    const data = await response.json();
    if (response.ok) {
        localStorage.setItem('user_token', data.token); // On cache le token ici
        localStorage.setItem('user_name', data.user.prenom);
        alert('Heureux de vous revoir !');
        window.location.href = 'forum.html';
    } else {
        alert('Erreur : ' + data.message);
    }
});