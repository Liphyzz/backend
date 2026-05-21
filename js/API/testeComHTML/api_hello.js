const http = require('http');

const hostname = '0.0.0.0';
const port = 3000;

// Função para manipular as requisições HTTP
const requestHandler = (req, res) => {
  // 👇 CORS (ESSENCIAL)
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Access-Control-Allow-Methods", "GET");

  res.setHeader("Content-Type", "application/json");

  if (req.url === "/api/v1/hello" && req.method === "GET") {
    res.statusCode = 200;
    res.end(
      JSON.stringify({
        message: "Olá Mundooooooo!",
      }),
    );
  } else {
    res.statusCode = 404;
    res.end(
      JSON.stringify({
        error: "Rota não encontrada",
      }),
    );
  }
};

// Criação do servidor
const server = http.createServer(requestHandler);

server.listen(port, hostname, () => {
    console.log(`Servidor rodando em http://${hostname}:${port}/api/v1/hello`);
});