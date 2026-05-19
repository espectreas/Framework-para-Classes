<?php

class LeitorSQL
{
    private $conteudo;
    private $tabelas = [];

    public function __construct($arquivo)
    {
        if (!file_exists($arquivo)) {
            throw new Exception("Arquivo não encontrado.");
        }

        $this->conteudo = file_get_contents($arquivo);

        $this->processarTabelas();
    }

    private function processarTabelas()
    {
        preg_match_all(
            '/CREATE TABLE `(.+?)` \((.*?)\)\s*ENGINE=/s',
            $this->conteudo,
            $matches,
            PREG_SET_ORDER
        );
        // cria baseado nas tabelas

        foreach ($matches as $match) {

            $nomeTabela = $match[1];
            $camposTexto = $match[2];

            $this->tabelas[$nomeTabela] = [];
            // define a chave pro nome e o valor pra uma array vazia

            $linhas = explode("\n", $camposTexto);

            foreach ($linhas as $linha) {

                $linha = trim($linha);

                // ignora linhas que não são atributos
                if (strpos($linha, '`') !== 0) {
                    //  if (!str_starts_with($linha, '`')) {
                    continue;
                }

                preg_match('/`(.+?)`\s+([a-zA-Z0-9()]+)/', $linha, $campo);

                $nomeCampo = $campo[1] ?? ''; // nome do atributo
                $tipoCampo = $campo[2] ?? ''; // o que vier depois

                $this->tabelas[$nomeTabela][$nomeCampo] = [
                    'tipo' => $tipoCampo,
                    'primary' => false
                ];
            }
        }

        // procura as chaves primárias
        preg_match_all(
            '/ALTER TABLE `(.+?)`(.*?)ADD PRIMARY KEY \(`(.+?)`\)/s',
            $this->conteudo,
            $primaryMatches,
            PREG_SET_ORDER
        );

        foreach ($primaryMatches as $match) {

            $tabela = $match[1];
            $campoPK = $match[3];

            if (isset($this->tabelas[$tabela][$campoPK])) {
                $this->tabelas[$tabela][$campoPK]['primary'] = true;
            }
        }

        // se tiver primary key, acha o atributo e adiciona true nele
    }

    /**
     * Retorna os nomes das tabelas
     */
    public function getTabelas()
    {
        return array_keys($this->tabelas);
    }

    /**
     * Retorna os atributos da tabela
     */
    public function getAtributos($tabela)
    {
        if (!isset($this->tabelas[$tabela])) {
            return [];
        }

        return $this->tabelas[$tabela];
    }

    public function SQLpraPHP($tipoSQL)
    {
        $tipoSQL = strtolower($tipoSQL);

        if (preg_match('/int/', $tipoSQL)) {
            return 'int';
        }

        if (preg_match('/varchar|char/', $tipoSQL)) {
            return 'string';
        }

        if (preg_match('/float|double/', $tipoSQL)) {
            return 'float';
        }

        if (preg_match('/bool/', $tipoSQL)) {
            return 'bool';
        }

        if (preg_match('/date|datetime|timestamp/', $tipoSQL)) {
            return 'string';
        }
    }

    // eis o problema
    function criarClasse($diretorio, $nomeClasse, $atributosClasse)
    {
        $atr = "";
        $gets = "";
        $sets = "";

        foreach ($atributosClasse as $nomeAtributo => $dados) {

            $tipoSQL = strtolower($dados['tipo']);
            $tipoPHP = $this->SQLpraPHP($tipoSQL);

            $atr .= "private $tipoPHP \$$nomeAtributo;\n\t";

            $gets .= "public function get" . ucfirst($nomeAtributo) . "(): $tipoPHP {\n";
            $gets .= "\t\treturn \$this->$nomeAtributo;\n";
            $gets .= "\t}\n\t";

            $sets .= "public function set" . ucfirst($nomeAtributo) . "($tipoPHP \$$nomeAtributo): void {\n";
            $sets .= "\t\t\$this->$nomeAtributo = \$$nomeAtributo;\n";
            $sets .= "\t}\n\t";
        }

        $conteudo = <<<CLASS
<?php

class $nomeClasse
{
    $atr

    $gets

    $sets
}

CLASS;

        $nomeArquivo = ucfirst($nomeClasse) . ".php";

        file_put_contents($diretorio . $nomeArquivo, $conteudo);

        echo "desce.\n";
    }
}
