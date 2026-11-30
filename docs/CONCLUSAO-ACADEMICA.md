# Conclusão — TaskManager

O TaskManager foi desenvolvido com o objetivo de aplicar, na prática, os conceitos de desenvolvimento web com PHP e MySQL. A aplicação permite que usuários criem uma conta, realizem autenticação e gerenciem suas próprias tarefas por meio das operações de inserção, consulta, atualização e exclusão.

A estrutura foi organizada seguindo a arquitetura MVC. Os Models concentram o acesso aos dados, as Views apresentam as telas e os Controllers recebem as requisições e coordenam o funcionamento da aplicação. A entrada principal está em `public/index.php`, responsável por inicializar os componentes e encaminhar as rotas.

Também foram aplicados dois padrões de projeto. O Singleton, na classe `Database`, controla a criação da conexão PDO, evitando instâncias repetidas durante a requisição. A Factory, implementada em `ModelFactory`, centraliza a criação dos Models e reduz o acoplamento entre os Controllers e as classes concretas.

Na parte de segurança, as senhas são armazenadas com hash bcrypt por meio de `password_hash()` e verificadas com `password_verify()`. O acesso às tarefas é limitado ao usuário autenticado, e as consultas utilizam parâmetros preparados com PDO. Os formulários também contam com token CSRF.

Com isso, o projeto demonstra a integração entre PHP, MySQL, MVC e Design Patterns em uma aplicação funcional, organizada e de fácil manutenção. A experiência permitiu compreender melhor a separação de responsabilidades, a reutilização de componentes e a importância de cuidados básicos de segurança no desenvolvimento de sistemas.
