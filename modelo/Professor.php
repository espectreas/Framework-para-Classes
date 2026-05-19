<?php

class Professor
{
    private int $id;
	private string $nome;
	private string $titulacao;
	

    public function getId(): int {
		return $this->id;
	}
	public function getNome(): string {
		return $this->nome;
	}
	public function getTitulacao(): string {
		return $this->titulacao;
	}
	

    public function setId(int $id): void {
		$this->id = $id;
	}
	public function setNome(string $nome): void {
		$this->nome = $nome;
	}
	public function setTitulacao(string $titulacao): void {
		$this->titulacao = $titulacao;
	}
	
}
