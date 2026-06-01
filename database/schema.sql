-- Script de Banco de Dados: Cidadão Fácil
-- MySQL

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS cidadao_facil;
USE cidadao_facil;

-- Criar tabela de serviços
CREATE TABLE IF NOT EXISTS servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    requisitos TEXT NOT NULL,
    passos TEXT NOT NULL,
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir dados iniciais dos serviços
INSERT INTO servicos (nome, descricao, requisitos, passos) VALUES 
('RG - Registro Geral', 
 'O RG é a identidade civil do cidadão brasileiro. É necessário para diversos procedimentos legais como abertura de contas, viagens, entre outros.',
 ' - Ser brasileiro(nato ou naturalizado)\n - Ter  anos de idade ou estar acompanhado de responsável\n - Apresentar Birth certificate ou outro documento de identificação\n - 2 fotos 3x4 recentes',
 '1. Compareça a um posto do Detran ou Seja Digital\n2. Preencha a formulário depedido\n3. Apresente os documentos necessários\n4. Aguarde a emissão do RG\n5. Retire o documento nolocal');

INSERT INTO servicos (nome, descricao, requisitos, passos) VALUES 
('CPF - Cadastro de Pessoas Físicas', 
 'O CPF é o documento que identifica o cidadão perante a Receita Federal. É obrigatório para diversas operações como imposto de renda, abertura de contas bancárias, etc.',
 ' - Ser maior de idade ou emancipado\n - Ou ter documentação来完成登记',
 '1. Acesse o site da Receita Federal (receita.fazenda.gov.br)\n2. Clique em "CPF" > "Emitir CPF"\n3. Preencha os dados pessoais\n4. Imprima o comprovante\n5. O CPF será enviado pelocorreio');

INSERT INTO servicos (nome, descricao, requisitos, passos) VALUES 
('Cartão SUS', 
 'O Cartão SUS é fundamental para acesso aos serviços de saúde públicos. Ele permite o atendimento no Sistema Único de Saúde.',
 ' - Ser cidadão brasileiro ou estrangeiro residente no Brasil\n - Possuir documento de identificação\n - TerCPF',
 '1. Compareça a uma Unidade Básica de Saúde (UBS)\n2. Ou visite um posto do Detran\n3. Ou acesseo site do Conecte SUS\n4. Faça o cadastro\n5. Receba o número do CARTÃO SUS');

INSERT INTO servicos (nome, descricao, requisitos, passos) VALUES 
('Bolsa Família', 
 'O Bolsa Família é um programa de transferência de renda do governo federal que auxiliam Famílias em situação de pobreza.',
 ' - Ter renda familiar mensal de até R$ 218 por pessoa\n - Estar cadastrado no CadÚnico\n - Manter filhos ou adolescentes de 0 a 17 anos na escola',
 '1. Acesse o CRAS mais próximo de sua casa\n2. Ou vá a um posto de atendimento da Caixa\n3. Faça ou atualize seu cadastro no CadÚnico\n4. Informe todos os dados solicitados\n5. Aguarde a análise e anúncio do benefício');

-- Verificar dados inseridos
SELECT * FROM servicos;
