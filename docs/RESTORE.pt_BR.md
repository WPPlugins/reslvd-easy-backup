# RESLVD Easy Backup – Backup e restauração

Antes de atualizar, salve os arquivos e o banco de dados do WordPress em um único ZIP no computador ou no servidor.

[Veja o tour de 20 segundos](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Configuração inicial

1. Instale o **RESLVD Easy Backup** pelo diretório do WordPress ou envie `reslvd-easy-backup.2.1.2.zip` em **Plugins → Adicionar plugin → Enviar plugin**. Ative o plugin.
2. Abra **Easy Backup → Configurações**. Para backups no servidor, mantenha a opção **Escolher automaticamente a pasta de backups** ativada. Para definir o caminho, desative a opção e informe em **Pasta de backups** uma pasta privada com permissão de gravação fora do WordPress e da raiz pública do site.
3. Em **Tabelas do banco de dados**, **Com prefixo do WordPress** costuma bastar. A opção **Todas as tabelas** inclui tabelas de outros aplicativos no mesmo banco. A importação também as substitui.
4. Quer receber avisos? Confira o endereço e ative as notificações. Use **Enviar e-mail de teste** para testar o envio sem salvar alterações.
5. Clique em **Salvar configurações**.

## Salvar ZIP no computador

**Easy Backup → Backups → Salvar ZIP no computador**. Mantenha esta aba aberta e espere o backup terminar antes de editar o site. Guarde o ZIP sem criptografia em um local seguro.

Use HTTPS e um navegador atualizado. Sem acesso direto aos arquivos, o navegador pode manter até 256 MiB na memória. Para backups maiores, use um navegador com acesso direto ou salve o ZIP no servidor.

## ZIP no seu servidor

1. Abra **Easy Backup → Backups** e confira o conteúdo em **Faça backup do seu site**.
2. Clique em **Criar backup**. Mantenha a aba aberta e evite editar o site até o fim do backup.
3. Clique em **Baixar backup**. Depois, use **Último backup → Baixar ZIP**.
4. Guarde uma cópia em local seguro fora do servidor. O ZIP pode conter credenciais e dados pessoais.

**A conexão caiu?** Abra o Easy Backup novamente e clique em **Retomar**. Se a gravação foi interrompida, talvez seja preciso recomeçar.

**Cancelar** descarta o backup em andamento. **Excluir** remove o ZIP concluído do servidor. As cópias baixadas ficam intactas.

## Conteúdo do ZIP

- `site/` contém os arquivos comuns e as pastas de `ABSPATH`, inclusive as vazias.
- `database.sql.gz` contém a exportação SQL compactada das tabelas selecionadas.
- `manifest.json` informa site, data, versão do WordPress, seleção de tabelas e quantidade de arquivos.
- `external-config/wp-config.php` é incluído se o arquivo de configuração estiver um nível acima de `ABSPATH`. Os demais arquivos externos ficam de fora.

## Restaurar o site manualmente

**Teste primeiro em uma instalação separada.**

**Antes de importar, faça um backup dos arquivos e do banco de dados de destino.** A importação usa `DROP TABLE IF EXISTS` para substituir tabelas de mesmo nome. Dados mais recentes podem ser perdidos para sempre.

1. Extraia o ZIP. Confira o site, a data e o conteúdo em `manifest.json`.
2. Copie o conteúdo de `site/` para a pasta do WordPress. Se `wp-config.php` ficava um nível acima, recoloque `external-config/wp-config.php` nesse local.
3. Descompacte **todos** os fluxos gzip de `database.sql.gz`. Em uma pasta vazia, execute `gzip -dc database.sql.gz > database.sql`.
4. Confira o **banco de dados de destino**. Importe o arquivo SQL com um cliente MySQL ou MariaDB.
5. Verifique as credenciais e o prefixo das tabelas em `wp-config.php`. Confira os URLs do site. Se mudar de domínio, use uma ferramenta de busca e substituição compatível com dados serializados.
6. Faça login. Confira páginas, posts, imagens e funções principais.

## Requisitos e limites

- WordPress 6.4 ou superior em site único, PHP 7.4 ou superior de 64 bits e zlib com `gzencode()`. Arquivos grandes usam ZIP64.
- **ZIP no seu servidor** — Pasta privada com permissão de gravação. No Unix, ela deve aceitar `0700`. Confira se algum alias do servidor web expõe a pasta ao público.
- Permissões de administração (`manage_options`). Os nonces do WordPress também protegem as solicitações. **Salvar ZIP no computador** (`install_plugins`).
- A versão gratuita cria backups completos manuais. Não inclui agendamento, backups incrementais, nuvem ou multisite.
- Links simbólicos e visualizações (views) selecionadas interrompem o backup. Tabelas, campos ou pastas muito grandes podem exceder os limites de tempo ou memória.
- A pasta permanece após a desinstalação. Guarde uma cópia externa antes de excluí-la.

## Notas técnicas

**ZIP no seu servidor** · **Espaço.** Reserve espaço para os arquivos sem compactação, o SQL em gzip, os arquivos temporários e o backup anterior.

**ZIP no seu servidor** · **Etapas.** O backup é feito em etapas curtas, sem Bash, `mysqldump` ou cron. Os arquivos de trabalho ficam na pasta privada. O ID da tarefa em andamento não é exportado.

**Consistência.** As tabelas são lidas em sequência. Novos pedidos podem alterar os dados. Se necessário, suspenda as gravações e faça também um backup consistente do servidor. As verificações CRC do ZIP não substituem um teste de restauração.

**E-mail.** A aceitação pelo `wp_mail()` não garante a entrega. Confira o endereço, a caixa de spam e as configurações de SMTP.

## Suporte

Suporte apenas em inglês e alemão.

Abra **Easy Backup → Suporte** ou escreva para [hello@reslvd.com](mailto:hello@reslvd.com). Veja as respostas em **Meus chamados**.

O formulário envia à RESLVD por HTTPS o URL do site, um identificador pseudônimo da conta e os dados do chamado. A RESLVD verifica a solicitação pelo site. As versões do plugin, do WordPress e do PHP e o estado da zlib são opcionais. O backup dispensa conexão com o suporte.

Nenhum backup ou log é anexado. Não envie senhas, logs ou arquivos privados. [Suporte e privacidade](https://reslvd.com/support/)

## Apoie o Easy Backup

**[Que tal me pagar um café? Ou dois?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Muito obrigado! ♥

## Licença

GPL-2.0-or-later · [Texto da licença](../LICENSE.txt)

## O Plugin Check indica o nome antigo da pasta

Se o Plugin Check espera `reslvd-manual-backup`, selecione a instalação atual em **Ferramentas → Plugin Check**. O caminho correto é `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Desative a versão antiga e instale o ZIP atual. Confira a instalação antes de remover a pasta antiga do plugin. **Mantenha a pasta privada de backups.**

O nome continua sendo **RESLVD Easy Backup** e o domínio de texto é `reslvd-easy-backup`. A equipe do WordPress.org define o nome no diretório. Renomear o ZIP não altera esse nome.
