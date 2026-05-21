import json
import os

def carregar_dados():
    # Se o arquivo não existir, retorna
    if not os.path.exists(".\python\CRUD\Dados.json"):
        return []

    # Abre o arquivo em modo leitura
    with open(".\python\CRUD\Dados.json", "r", encoding="utf-8") as arquivo:
        # Onde o r é para abrir o arquivo somente leitura READ
        return json.load(arquivo)
    
def salvar_dados(dados):
    # Abre o arquivo em modo escrita
    with open(".\python\CRUD\Dados.json", "w", encoding="utf-8") as arquivo:
        # Onde w é escrita WRITE
        # Indent para deixar o json organizado
        json.dump(dados, arquivo, indent=4, ensure_ascii=False)

def criar_pessoa(nome, idade):
    dados = carregar_dados()
    # Gera um ID simples

    novo_id = 1
    if dados:
        novo_id = dados[-1]["id"] + 1

    pessoa = {
        "id": novo_id,
        "nome": nome,
        "idade": idade
    }

    dados.append(pessoa)
    salvar_dados(dados)

    print("Pessoa cadastrada com sucesso!")

def listar_pessoas():
    dados = carregar_dados()

    if not dados:
        print("Nenhum registro encontrado")
        return

    for pessoa in dados:
        print(f"ID: {pessoa['id']} | Nome: {pessoa['nome']} | Idade: {pessoa['idade']}")

def atualizar_pessoa(id, novo_nome, nova_idade):
    dados = carregar_dados()

    for pessoa in dados:
        if pessoa["id"] == id:
            pessoa["nome"] = novo_nome
            pessoa["idade"] = nova_idade
            salvar_dados(dados)
            print("Pessoa atualizada com sucesso!")
            return
    print("ID não encontrado.")

def deletar_pessoa(id):
    dados = carregar_dados()
    dados = [pessoa for pessoa in dados if pessoa["id"] != id]

    salvar_dados(dados)

    print("Pessoa removida com sucesso.")

while True:
    os.system("cls" if os.name == "nt" else "clear")
    print("===== MENU =====")
    print("1. Cadastrar pessoa")
    print("2. Listar pessoas")
    print("3. Atualizar pessoa")
    print("4. Deletar pessoa")
    print("5. Sair")

    escolha = input("\nEscolha uma opção: ")

    match escolha:
        case "1":
            os.system("cls" if os.name == "nt" else "clear")
            print()
            nome = input("Digite o nome: ")
            idade = int(input("Digite a idade: "))
            criar_pessoa(nome, idade)
        case "2":
            os.system("cls" if os.name == "nt" else "clear")
            listar_pessoas()
        case "3":
            os.system("cls" if os.name == "nt" else "clear")
            id = int(input("Digite o ID da pessoa a ser atualizada: "))
            novo_nome = input("Digite o novo nome: ")
            nova_idade = int(input("Digite a nova idade: "))
            atualizar_pessoa(id, novo_nome, nova_idade)
        case "4":
            os.system("cls" if os.name == "nt" else "clear")
            id = int(input("Digite o ID da pessoa a ser deletada: "))
            deletar_pessoa(id)
        case "5":
            os.system("cls" if os.name == "nt" else "clear")
            print("Saindo...")
            break
        case _:
            print("Opção inválida. Tente novamente.")

    input("\nPressione Enter para voltar ao menu...")