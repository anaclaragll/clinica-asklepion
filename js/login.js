(() => {
  const auth = window.AsklepionAuth;

  const form = document.getElementById('loginForm');
  const cpfInput = document.getElementById('cpf');
  const senhaInput = document.getElementById('senha');
  const message = document.getElementById('loginMessage');
  const segmentButtons = document.querySelectorAll('.segment-btn');

  let selectedRole = 'paciente';

  auth.attachCpfMask(cpfInput);

  segmentButtons.forEach((button) => {
    button.addEventListener('click', () => {
      selectedRole = button.dataset.role;

      segmentButtons.forEach((item) => {
        item.classList.toggle('active', item === button);
      });

      message.textContent = '';
    });
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    try {

      const resposta = await fetch('api/login.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          cpf: cpfInput.value,
          senha: senhaInput.value,
          tipo: selectedRole
        })
      });

      const dados = await resposta.json();

      if (!dados.sucesso) {
        message.textContent = dados.mensagem;
        message.classList.add('error');
        return;
      }

      if (dados.usuario.tipo === 'paciente') {
        window.location.href = 'index.html';
      }
      else if (dados.usuario.tipo === 'medico') {
        window.location.href = 'medico.html';
      }
      else if (dados.usuario.tipo === 'equipe') {
        window.location.href = 'equipe.html';
      }

    }
    catch (erro) {

      console.error(erro);

      message.textContent = 'Erro ao conectar ao servidor.';
      message.classList.add('error');

    }

  });

})();