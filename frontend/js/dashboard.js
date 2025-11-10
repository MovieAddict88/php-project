document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.querySelectorAll('.nav-link');
    const views = document.querySelectorAll('.view');
    const addClientBtn = document.getElementById('add-client-btn');
    const addClientModal = document.getElementById('add-client-modal');
    const closeModal = document.querySelector('.close');
    const addClientForm = document.getElementById('add-client-form');
    const clientsTable = document.getElementById('clients-table').getElementsByTagName('tbody')[0];
    const usersTable = document.getElementById('users-table').getElementsByTagName('tbody')[0];
    const invoicesTable = document.getElementById('invoices-table').getElementsByTagName('tbody')[0];
    const paymentsTable = document.getElementById('payments-table').getElementsByTagName('tbody')[0];
    const monitoringTable = document.getElementById('monitoring-table').getElementsByTagName('tbody')[0];
    const disconnectedTable = document.getElementById('disconnected-table').getElementsByTagName('tbody')[0];

    // Navigation
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = link.getAttribute('data-target');

            views.forEach(view => {
                view.style.display = view.id === target ? 'block' : 'none';
            });

            navLinks.forEach(navLink => {
                navLink.classList.remove('active');
            });
            link.classList.add('active');
        });
    });

    // Modal
    addClientBtn.addEventListener('click', () => {
        addClientModal.style.display = 'block';
    });

    closeModal.addEventListener('click', () => {
        addClientModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target == addClientModal) {
            addClientModal.style.display = 'none';
        }
    });

    // Fetch and display clients
    async function getClients() {
        const response = await fetch('../backend/api/clients/');
        const data = await response.json();

        clientsTable.innerHTML = '';
        if (data.data) {
            data.data.forEach(client => {
                const row = clientsTable.insertRow();
                row.innerHTML = `
                    <td>${client.name}</td>
                    <td>${client.email}</td>
                    <td>${client.phone}</td>
                    <td><span class="status ${client.status.toLowerCase()}">${client.status}</span></td>
                    <td>
                        <button class="btn btn-sm" onclick="editClient(${client.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteClient(${client.id})">Delete</button>
                    </td>
                `;
            });
        }
    }

    // Reconnect client
    window.reconnectClient = async (id) => {
        if (confirm('Are you sure you want to reconnect this client?')) {
            const response = await fetch('../backend/api/disconnected/reconnect.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ client_id: id })
            });

            const result = await response.json();
            alert(result.message);
            if (result.message === 'Client reconnected successfully.') {
                getDisconnectedClients();
                getClients();
            }
        }
    };

    // Delete invoice
    window.deleteInvoice = async (id) => {
        if (confirm('Are you sure you want to delete this invoice?')) {
            const response = await fetch('../backend/api/invoices/delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            });

            const result = await response.json();
            alert(result.message);
            if (result.message === 'Invoice deleted successfully.') {
                getInvoices();
            }
        }
    };

    // Edit invoice
    const editInvoiceModal = document.getElementById('edit-invoice-modal');
    const editInvoiceForm = document.getElementById('edit-invoice-form');
    const editInvoiceCloseModal = editInvoiceModal.querySelector('.close');

    editInvoiceCloseModal.addEventListener('click', () => {
        editInvoiceModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target == editInvoiceModal) {
            editInvoiceModal.style.display = 'none';
        }
    });

    window.editInvoice = async (id) => {
        const response = await fetch(`../backend/api/invoices/?id=${id}`); // This endpoint needs to be created
        const invoice = await response.json();

        document.getElementById('edit-invoice-id').value = invoice.id;
        document.getElementById('edit-invoice-client-id').value = invoice.client_id;
        document.getElementById('edit-invoice-amount').value = invoice.amount;
        document.getElementById('edit-invoice-due-date').value = invoice.due_date;
        document.getElementById('edit-invoice-status').value = invoice.status;
        editInvoiceModal.style.display = 'block';
    };

    editInvoiceForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(editInvoiceForm);
        const data = Object.fromEntries(formData.entries());

        const response = await fetch('../backend/api/invoices/update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        alert(result.message);
        if (result.message === 'Invoice updated successfully.') {
            editInvoiceModal.style.display = 'none';
            getInvoices();
        }
    });

    // Delete user
    window.deleteUser = async (id) => {
        if (confirm('Are you sure you want to delete this user?')) {
            const response = await fetch('../backend/api/users/delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            });

            const result = await response.json();
            alert(result.message);
            if (result.message === 'User deleted successfully.') {
                getUsers();
            }
        }
    };

    // Edit user
    const editUserModal = document.getElementById('edit-user-modal');
    const editUserForm = document.getElementById('edit-user-form');
    const editUserCloseModal = editUserModal.querySelector('.close');

    editUserCloseModal.addEventListener('click', () => {
        editUserModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target == editUserModal) {
            editUserModal.style.display = 'none';
        }
    });

    window.editUser = async (id) => {
        const response = await fetch(`../backend/api/users/?id=${id}`); // This endpoint needs to be created
        const user = await response.json();

        document.getElementById('edit-user-id').value = user.id;
        document.getElementById('edit-username').value = user.username;
        document.getElementById('edit-user-email').value = user.email;
        document.getElementById('edit-role').value = user.role;
        editUserModal.style.display = 'block';
    };

    editUserForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(editUserForm);
        const data = Object.fromEntries(formData.entries());

        const response = await fetch('../backend/api/users/update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        alert(result.message);
        if (result.message === 'User updated successfully.') {
            editUserModal.style.display = 'none';
            getUsers();
        }
    });

    // Add new client
    addClientForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(addClientForm);
        const data = Object.fromEntries(formData.entries());

        const response = await fetch('../backend/api/clients/create.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        alert(result.message);
        if (result.message === 'Client created successfully.') {
            addClientModal.style.display = 'none';
            addClientForm.reset();
            getClients();
        }
    });

    // Logout
    document.getElementById('logout-btn').addEventListener('click', async () => {
        const response = await fetch('../backend/api/logout.php', { method: 'POST' });
        const data = await response.json();
        if (data.message === 'Logout successful.') {
            window.location.href = 'index.html';
        }
    });

    let currentUserId;

    async function getUserId() {
        const response = await fetch('../backend/api/get_user_id.php');
        const data = await response.json();
        currentUserId = data.user_id;
        if (document.getElementById('user_id')) {
            document.getElementById('user_id').value = currentUserId;
        }
        if (document.getElementById('edit-user_id')) {
            document.getElementById('edit-user_id').value = currentUserId;
        }
    }

    // Initial load
    getUserId();
    getClients();
    getUsers();
    getInvoices();
    getPayments();
    getMonitoringData();
    getDisconnectedClients();
    updateClientStatusChart();

    // Delete client
    window.deleteClient = async (id) => {
        if (confirm('Are you sure you want to delete this client?')) {
            const response = await fetch('../backend/api/clients/delete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            });

            const result = await response.json();
            alert(result.message);
            if (result.message === 'Client deleted successfully.') {
                getClients();
            }
        }
    };

    // Edit client
    const editClientModal = document.getElementById('edit-client-modal');
    const editClientForm = document.getElementById('edit-client-form');
    const editCloseModal = editClientModal.querySelector('.close');

    editCloseModal.addEventListener('click', () => {
        editClientModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target == editClientModal) {
            editClientModal.style.display = 'none';
        }
    });

    window.editClient = async (id) => {
        const response = await fetch(`../backend/api/clients/?id=${id}`); // This endpoint needs to be created
        const client = await response.json();

        document.getElementById('edit-client-id').value = client.id;
        document.getElementById('edit-name').value = client.name;
        document.getElementById('edit-email').value = client.email;
        document.getElementById('edit-phone').value = client.phone;
        document.getElementById('edit-address').value = client.address;
        document.getElementById('edit-status').value = client.status;
        document.getElementById('edit-due-date').value = client.due_date;
        editClientModal.style.display = 'block';
    };

    editClientForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(editClientForm);
        const data = Object.fromEntries(formData.entries());

        const response = await fetch('../backend/api/clients/update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        alert(result.message);
        if (result.message === 'Client updated successfully.') {
            editClientModal.style.display = 'none';
            getClients();
        }
    });

    // Fetch and display users
    async function getUsers() {
        const response = await fetch('../backend/api/users/');
        const data = await response.json();

        usersTable.innerHTML = '';
        if (data.data) {
            data.data.forEach(user => {
                const row = usersTable.insertRow();
                row.innerHTML = `
                    <td>${user.username}</td>
                    <td>${user.email}</td>
                    <td>${user.role}</td>
                    <td>
                        <button class="btn btn-sm" onclick="editUser(${user.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})">Delete</button>
                    </td>
                `;
            });
        }
    }

    // Fetch and display invoices
    async function getInvoices() {
        const response = await fetch('../backend/api/invoices/');
        const data = await response.json();

        invoicesTable.innerHTML = '';
        if (data.data) {
            data.data.forEach(invoice => {
                const row = invoicesTable.insertRow();
                row.innerHTML = `
                    <td>${invoice.client_name}</td>
                    <td>₱${invoice.amount}</td>
                    <td>${new Date(invoice.due_date).toLocaleDateString()}</td>
                    <td><span class="status ${invoice.status.toLowerCase()}">${invoice.status}</span></td>
                    <td>
                        <button class="btn btn-sm" onclick="editInvoice(${invoice.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteInvoice(${invoice.id})">Delete</button>
                    </td>
                `;
            });
        }
    }

    // Fetch and display payments
    async function getPayments() {
        const response = await fetch('../backend/api/payments/');
        const data = await response.json();

        paymentsTable.innerHTML = '';
        if (data.data) {
            data.data.forEach(payment => {
                const row = paymentsTable.insertRow();
                row.innerHTML = `
                    <td>${payment.invoice_id}</td>
                    <td>₱${payment.amount}</td>
                    <td>${payment.payment_method}</td>
                    <td>${new Date(payment.payment_date).toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true })}</td>
                `;
            });
        }
    }

    // Fetch and display monitoring data
    async function getMonitoringData() {
        const response = await fetch('../backend/api/monitoring/');
        const data = await response.json();

        monitoringTable.innerHTML = '';
        if (data.data) {
            data.data.forEach(item => {
                const row = monitoringTable.insertRow();
                row.innerHTML = `
                    <td>${item.user_name || 'N/A'}</td>
                    <td>${item.client_name || 'N/A'}</td>
                    <td>${item.activity}</td>
                    <td>${new Date(item.timestamp).toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true })}</td>
                `;
            });
        }
    }

    // Fetch and display disconnected clients
    async function getDisconnectedClients() {
        const response = await fetch('../backend/api/disconnected/');
        const data = await response.json();

        disconnectedTable.innerHTML = '';
        if (data.data) {
            data.data.forEach(client => {
                const row = disconnectedTable.insertRow();
                row.innerHTML = `
                    <td>${client.client_name}</td>
                    <td>${client.reason}</td>
                    <td>${new Date(client.disconnection_date).toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true })}</td>
                    <td>
                        <button class="btn btn-sm" onclick="reconnectClient(${client.client_id})">Reconnect</button>
                    </td>
                `;
            });
        }
    }

    // Chart.js for client status
    const ctx = document.getElementById('client-status-chart').getContext('2d');
    let clientStatusChart;

    async function updateClientStatusChart() {
        const response = await fetch('../backend/api/clients/status_counts.php');
        const counts = await response.json();
        const data = {
            labels: ['PAID', 'UNPAID', 'PENDING', 'DISCONNECTED'],
            datasets: [{
                label: 'Client Status',
                data: [counts.PAID, counts.UNPAID, counts.PENDING, counts.DISCONNECTED],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(54, 162, 235, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(54, 162, 235, 1)'
                ],
                borderWidth: 1
            }]
        };

        if (clientStatusChart) {
            clientStatusChart.data = data;
            clientStatusChart.update();
        } else {
            clientStatusChart = new Chart(ctx, {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    }

    // Update chart on relevant actions
    const originalGetClients = getClients;
    getClients = async () => {
        await originalGetClients();
        updateClientStatusChart();
    };

    const originalReconnectClient = window.reconnectClient;
    window.reconnectClient = async (id) => {
        await originalReconnectClient(id);
        updateClientStatusChart();
    };
});
