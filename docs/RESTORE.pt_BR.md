# RESLVD Easy Backup: Guia de Backup e Restauração

Backups manuais para **instalações únicas do WordPress**. Sem Bash, sem `mysqldump`, sem job de cron do servidor, sem cadastro externo e sem dependência de nuvem.

## Instalação

[Veja o fluxo de backup e as capturas de tela](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. No WordPress, acesse **Plugins → Adicionar plugin → Enviar plugin** e escolha `reslvd-easy-backup.2.0.1.zip`.
2. Ative o plugin e escolha **Easy Backup** na parte superior da barra de administração do WordPress.
3. Revise o diretório sugerido para o backup. Deve estar **fora do diretório público do web root** e acessível para o PHP. Se o WordPress não conseguir criar o diretório automaticamente, insira um caminho absoluto no servidor e clique em **Salvar configurações**.
4. Escolha se deseja exportar apenas as tabelas com o prefixo do WordPress ou todas as tabelas do banco de dados. Você pode alterar o endereço de e-mail para notificações. Por padrão, o RESLVD Easy Backup usa o e-mail do administrador do WordPress. Para desativar as notificações, acesse Configurações.
5. Clique em **Criar backup** e mantenha a aba do navegador aberta. Quando o backup terminar, baixe o arquivo ZIP. Se a conexão cair, reabra a página e clique em **Retomar**. Se o servidor detectar uma interrupção na gravação, o backup parcial será descartado e você precisará começar de novo.

## O que está incluído no backup?

- `site/`: Todos os arquivos regulares e pastas vazias **dentro de `ABSPATH`** (o diretório de instalação do WordPress).
- `database.sql.gz` contém uma exportação SQL das tabelas com o prefixo do WordPress ou, se você preferir, de todas as tabelas base do mesmo banco de dados.
- `external-config/wp-config.php`: Incluído também quando o arquivo de configuração do WordPress está em um diretório acima de `ABSPATH`.
- `manifest.json`: Metadados básicos sobre o backup, como URL do site, hora de criação, versão do WordPress, escopo das tabelas e quantidade de arquivos.

**Importante:** Os arquivos do site são armazenados sem nenhuma compressão adicional. Assim, o arquivo compactado pode ser descompactado em etapas curtas e reversíveis. O arquivo SQL é comprimido com o programa gzip. Tecnicamente, o arquivo é composto por vários arquivos comprimidos pelo programa gzip. Para descompactar o arquivo de exportação do banco de dados, você pode usar uma command como `gzip -dc database.sql.gz > database.sql`, em um sistema que tenha o programa gzip instalado. Os arquivos de sites externos que estão fora da diretoria `ABSPATH` (exceto o arquivo `wp-config.php`) não são incluídos no arquivo compactado.

## Restauração manual

**Teste a restauração primeiro em um ambiente de homologação ou desenvolvimento.** A versão 2.0.1 **não** inclui um botão de restauração e ainda não foi verificada em ambientes de produção.

1. Extraia o ZIP no seu computador e leia `manifest.json`. Confirme que o arquivo corresponde ao site correto e inclui as tabelas desejadas.
2. Antes de fazer alterações, crie um backup adicional do site de destino e do banco de dados.
3. Copie o conteúdo de `site/` de volta para o diretório correto de instalação do WordPress. Se `wp-config.php` ficava um nível acima desse diretório, copie `external-config/wp-config.php` para o local original. **Não mova o arquivo automaticamente para a raiz pública do site.**
4. Descompacte `database.sql.gz` por completo com um programa compatível com gzip. Use um cliente adequado para importar o arquivo SQL no banco de dados MySQL ou MariaDB correto. O arquivo contém instruções `DROP TABLE IF EXISTS` e **substitui as tabelas incluídas**. Importar em um site em produção pode sobrescrever dados de forma irreversível.
5. Confira as credenciais do banco de dados, o prefixo das tabelas e os URLs. Se for restaurar em outro domínio, use uma ferramenta de busca e substituição compatível com dados serializados.

O banco de dados do WordPress pode mudar durante as etapas do backup. A exportação **não é um instantâneo transacional do banco de dados**. Se a consistência das transações for essencial, ative o modo de manutenção ou interrompa as gravações e faça também um backup externo consistente do servidor.

## Requisitos e limitações

- WordPress 6.4+ e PHP 7.4+.
- É necessário **PHP de 64 bits** porque o suporte ao ZIP64 é necessário para backups maiores.
- O módulo PHP **zlib** deve estar disponível para exportações de banco de dados no formato gzip.
- É necessário um diretório local gravável **fora do diretório público do web root** com espaço de armazenamento livre suficiente. As permissões de arquivo e o acesso possíveis por meio de aliases adicionais do servidor web dependem do ambiente de hospedagem.
- **Sem links simbólicos** – Se houver um link simbólico no diretório de instalação, o processo será interrompido para evitar que um backup incompleto seja indicado como bem-sucedido.
- As visualizações do banco de dados (views) ainda não são exportadas. Se a seleção contiver uma visualização, o plugin exibirá uma mensagem de erro.
- Campos de banco de dados muito grandes, tabelas enormes, limites de proxy, memória PHP baixa ou listagens de diretórios muito grandes podem ainda impedir o backup, apesar do design em blocos.
- Os checksums CRC do ZIP são calculados durante a escrita. O plugin **não** realiza uma verificação automática de restauração.
- Nenhum backup automático, armazenamento na nuvem, backups incrementais, backups de multisite ou restauração em um clique na versão 2.0.1.
- Permissões administrativas (`manage_options`) são necessárias para executar, baixar e excluir backups. Nomes de WordPress são usados também.
- A pasta de backups permanece no servidor após a desativação ou desinstalação do plugin. **Só exclua os backups se tiver uma cópia externa.**

## Notas técnicas

- O plugin guarda os arquivos temporários e o estado do processo somente na pasta privada de backups. O novo backup fica disponível assim que a gravação do arquivo termina com sucesso. Só então o anterior é removido.
- Os dados do arquivo são escritos em blocos. Caso a conexão de rede seja perdida, os trabalhos resumíveis podem ser continuados. Se o plugin detectar uma escrita incompleta, o backup parcial será descartado.
- O uso do disco é aproximadamente o tamanho dos arquivos do WordPress descomprimidos **mais** os dados do backup SQL e da arquitetura temporária. Como os payloads dos arquivos não são comprimidos dentro do arquivo ZIP, deve haver espaço livre suficiente.
- As notificações de sucesso e erro usam `wp_mail()`. Use o botão **Enviar e-mail de teste** para verificar se o WordPress aceita uma mensagem. Um resultado bem-sucedido não garante entrega no e-mail; configure uma conexão SMTP confiável e verifique o filtro de spam se o e-mail estiver ausente.

## Suporte privado

A RESLVD oferece suporte apenas em inglês e alemão.

Os backups são executados localmente sem conexão com o suporte. Para entrar em contato com o RESLVD por HTTPS, acesse **Easy Backup → Suporte**. O preenchimento de um formulário de suporte envia a URL do site, um ID de administrador anônimo e os detalhes da solicitação para o RESLVD. O plugin não anexa backups ou logs. Nunca cole senhas ou outros segredos em um chamado.

Incluir detalhes do sistema é opcional. Acesse **Meus chamados** para ler respostas e seguir os passos, ou envie um e-mail para [hello@reslvd.com](mailto:hello@reslvd.com). Consulte [Suporte e privacidade](https://reslvd.com/support/).

## Apoie o Easy Backup

**[Que tal me pagar um café? Ou dois?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Muito obrigado ♥

## Licença

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check e nome da pasta do plugin

Se o Plugin Check espera `reslvd-manual-backup` enquanto o domínio de texto é `reslvd-easy-backup`, verifique se você selecionou o novo plugin no **Ferramentas → Plugin Check**, e não uma cópia antiga. O plugin deve estar localizado em `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Desative o plugin antigo e instale o ZIP atual no **Plugins → Adicionar plugin → Enviar plugin**. Após confirmar que a instalação nova está funcionando, remova o diretório inativo do plugin antigo; nunca exclua o diretório de armazenamento privado de backup.

Ao enviar o plugin ao WordPress.org, a equipe de revisão precisa atribuir o link permanente solicitado, `reslvd-easy-backup`. Um arquivo ZIP não pode alterar o link permanente reservado no WordPress.org. O plugin continua se chamando **RESLVD Easy Backup** e seu domínio de texto continua sendo `reslvd-easy-backup`.
