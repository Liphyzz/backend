import json
import os

# Menu CRUD - Create, Read, Update, Delete
def menu():
    print("===== MENU DE CONTATOS =====")
    print("1. Adicionar contato")
    print("2. Listar contatos")
    print("3. Atualizar contato")
    print("4. Excluir contato")
    print("5. Sair")
     
def ler_dados():
    if not os.path.exists("python\CRUD_granularidade\contatos.json"):
        return {"alunos": [], "professores": []}
    
    with open("python\CRUD_granularidade\contatos.json", "r", encoding="utf-8") as arquivo:
        return json.load(arquivo)

def salvar_dados(dados):
    with open("python\CRUD_granularidade\contatos.json", "w", encoding="utf-8") as arquivo:
        json.dump(dados, arquivo, indent = 4, ensure_ascii = False)

# Função para escolher grupo de contatos
def escolher_grupo():
    os.system("cls" if os.name == "nt" else "clear")
    print("Tipo de contato:")
    print("1. Aluno")
    print("2. Professor")
    opcao = input("Digite o número do grupo: ")

    match opcao:
        case "1":
            return "alunos"
        case "2":
            return "professores"
        case _:
            print("Opção inválida. Voltando ao menu principal.")
            return None

def adicionar():
    os.system("cls" if os.name == "nt" else "clear")
    print("===== ADICIONAR CONTATO =====\n")

    grupo = escolher_grupo()
    if not grupo:
        return
    
    nome = input("Nome: ")
    telefone = input("Telefone: ")

    dados = ler_dados()

    dados[grupo].append({
        "nome": nome,
        "telefone": telefone
    })

    salvar_dados(dados)
    print("Contato adicionado com sucesso!")

def listar():
    os.system("cls" if os.name == "nt" else "clear")
    print("===== LISTAR CONTATOS =====\n")

    grupo = escolher_grupo()
    if not grupo:
        return

    dados = ler_dados()
    print(f"\nLista de {grupo.title()}")

    for index, contato in enumerate(dados[grupo], start=1):
        print(f"{index}. {contato['nome']} - {contato['telefone']}")

def atualizar():
    os.system("cls" if os.name == "nt" else "clear")
    print("===== ATUALIZAR CONTATO =====\n")

    grupo = escolher_grupo()
    if not grupo:
        return
    
    dados = ler_dados()

    index = int(input("Index do contato: ")) -1

    if index < 0 or index > len(dados[grupo]):

        return

    nome = input("Novo nome:")
    telefone = input("Novo telefone: ")

    dados[grupo][index] = {
        "nome": nome,
        "telefone": telefone
    }

    salvar_dados(dados)
    print("Contato atualizado com sucesso!")

def excluir():
    os.system("cls" if os.name == "nt" else "clear")
    print("===== EXCLUIR CONTATO =====\n")

    grupo = escolher_grupo()
    if not grupo:
        return
    
    dados = ler_dados()

    index = int(input("Index do contato: ")) -1

    if index < 0 or index > len(dados[grupo]):
        print("Index inválido.")
        return

    del dados[grupo][index]

    salvar_dados(dados)
    print("Contato excluído com sucesso!")

def main():
    while True:
        os.system("cls" if os.name == "nt" else "clear")
        menu()
        opcao = input("\nEscolha uma opção: ")

        match opcao:
            case "1":
                adicionar()
            case "2":
                listar()
            case "3":
                atualizar()
            case "4":
                excluir()
            case "5":
                print("Saindo...")
                break
            case _:
                print("Opção inválida. Tente novamente.")
        
        input("\nPressione Enter para voltar ao menu...")

# Chama a execução do programa
main()