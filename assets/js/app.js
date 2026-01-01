const API_URL = 'http://localhost/API-Manajemen-Pengguna/api';
const userModal = new bootstrap.Modal(document.getElementById('userModal'), {});

function showAlert(message, type = 'danger') {
    const alertPlaceholder = document.getElementById('alertPlaceholder');
    const wrapper = document.createElement('div');
    wrapper.innerHTML = [
        `<div class="alert alert-${type} alert-dismissible" role="alert">`,
        `   <div>${message}</div>`,
        '   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>',
        '</div>'
    ].join('');
    alertPlaceholder.append(wrapper);
}

async function login() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const response = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        const data = await response.json();

        if (response.ok) {
            localStorage.setItem('token', data.token);
            window.location.href = 'dashboard.html';
        } else {
            showAlert(data.message);
        }
    } catch (error) {
        showAlert('An error occurred');
    }
}

function logout() {
    localStorage.removeItem('token');
    window.location.href = 'index.html';
}

async function publicRegister() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const response = await fetch(`${API_URL}/register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, password })
        });
        const data = await response.json();

        if (response.ok) {
            alert('Registration successful! Please login.');
            window.location.href = 'index.html';
        } else {
            showAlert(data.message);
        }
    } catch (error) {
        showAlert('An error occurred');
    }
}

async function loadUsers() {
    const token = localStorage.getItem('token');
    try {
        const response = await fetch(`${API_URL}/users`, {
            headers: { 'Authorization': `Bearer ${token}` }
        });
        if (response.status === 401) return logout();

        const users = await response.json();
        const tbody = document.getElementById('userTableBody');
        tbody.innerHTML = '';

        users.forEach(user => {
            tbody.innerHTML += `
                <tr>
                    <td>${user.id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>${user.created_at}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editUser(${user.id}, '${user.name}', '${user.email}')">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})">Delete</button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        console.error(error);
    }
}

function resetForm() {
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('modalTitle').innerText = 'Add User';
    document.getElementById('password').required = true;
    document.getElementById('passwordHelp').innerText = 'Required for new users.';
}

function editUser(id, name, email) {
    document.getElementById('userId').value = id;
    document.getElementById('name').value = name;
    document.getElementById('email').value = email;
    document.getElementById('password').value = '';
    document.getElementById('password').required = false;
    document.getElementById('passwordHelp').innerText = 'Leave blank to keep current password.';
    document.getElementById('modalTitle').innerText = 'Edit User';
    userModal.show();
}

async function saveUser() {
    const id = document.getElementById('userId').value;
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const token = localStorage.getItem('token');

    const url = id ? `${API_URL}/users/${id}` : `${API_URL}/register`;
    const method = id ? 'PUT' : 'POST';

    const body = { name, email };
    if (password) body.password = password;

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(body)
        });
        const data = await response.json();

        if (response.ok) {
            userModal.hide();
            if (id) { // Refresh list if edit
                loadUsers();
            } else {
                loadUsers(); // Refresh list if add (register endpoint adds user)
            }
            alert('Success');
        } else {
            alert(data.message);
        }
    } catch (error) {
        alert('An error occurred');
    }
}

async function deleteUser(id) {
    if (!confirm('Are you sure?')) return;
    const token = localStorage.getItem('token');

    try {
        const response = await fetch(`${API_URL}/users/${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${token}` }
        });

        if (response.ok) {
            loadUsers();
        } else {
            alert('Failed to delete');
        }
    } catch (error) {
        alert('Error');
    }
}
