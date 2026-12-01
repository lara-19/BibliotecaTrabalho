use mydb;
INSERT INTO livro (titulo, autor, anopublicacao, editora, genero) VALUES
('Dom Casmurro', 'Machado de Assis', '1899-01-01', 'Garnier', 'Romance'),
('O Pequeno Principe', 'Antoine de Saint-Exupery', '1943-01-01', 'Agir', 'Fantasia'),
('Harry Potter e a Pedra Filosofal', 'J.K. Rowling', '1997-01-01', 'Rocco', 'Fantasia'),
('A Culpa e das Estrelas', 'John Green', '2012-01-01', 'Intrinseca', 'Romance'),
('O Hobbit', 'J.R.R. Tolkien', '1937-01-01', 'HarperCollins', 'Fantasia'),
('1984', 'George Orwell', '1949-01-01', 'Companhia das Letras', 'Ficcao'),
('O Diario de Anne Frank', 'Anne Frank', '1947-01-01', 'Record', 'Biografia'),
('Capitaes da Areia', 'Jorge Amado', '1937-01-01', 'Companhia das Letras', 'Drama'),
('A Revolucao dos Bichos', 'George Orwell', '1945-01-01', 'Companhia das Letras', 'Satira'),
('Extraordinario', 'R.J. Palacio', '2012-01-01', 'Intrinseca', 'Drama'),
('It: A Coisa', 'Stephen King', '1986-01-01', 'Suma', 'Terror'),
('O Alquimista', 'Paulo Coelho', '1988-01-01', 'Planeta', 'Aventura'),
('Percy Jackson e o Ladrao de Raios', 'Rick Riordan', '2005-01-01', 'Intrinseca', 'Fantasia'),
('Orgulho e Preconceito', 'Jane Austen', '1813-01-01', 'Martin Claret', 'Romance'),
('A Menina que Roubava Livros', 'Markus Zusak', '2005-01-01', 'Intrinseca', 'Drama');

INSERT INTO leitor (nome, email, cpf, senha, foto) VALUES
('Ana Clara Souza', 'ana.clara@email.com', '12345678901', '123456', 'ana.jpg'),
('Pedro Henrique Lima', 'pedro.lima@email.com', '23456789012', '123456', 'pedro.jpg'),
('Mariana Oliveira', 'mariana.oliveira@email.com', '34567890123', '123456', 'mariana.jpg'),
('Lucas Ferreira', 'lucas.ferreira@email.com', '45678901234', '123456', 'lucas.jpg'),
('Julia Martins', 'julia.martins@email.com', '56789012345', '123456', 'julia.jpg');

INSERT INTO funcionario (nome, cpf, email, senha, foto) VALUES
('Carlos Eduardo Silva', '11122233344', 'carlos@email.com', '123456', 'ana.jpg'),
('Fernanda Alves', '22233344455', 'fernanda@email.com', '123456', 'pedro.jpg'),
('Roberto Mendes', '33344455566', 'roberto@email.com', '123456', 'mariana.jpg'),
('Amanda Ribeiro', '44455566677', 'amanda@email.com', '123456', 'lucas.jpg'),
('Thiago Martins', '55566677788', 'thiago@email.com', '123456', 'julia.jpg');

INSERT INTO emprestimo
(data_entrega, data_recebimento, idleitor, idlivro, idfuncionario) VALUES
('2026-11-30', '2026-12-15', 1, 1, 1),
('2026-11-30', '2026-12-15', 2, 3, 2),
('2026-12-01', '2026-12-16', 3, 5, 3),
('2026-12-02', '2026-12-17', 4, 7, 4),
('2026-12-03', '2026-12-18', 5, 10, 5);