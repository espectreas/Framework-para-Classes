<?php

class Curso
{
    private int $id;
	private string $nome;
	private int $duracao;
	

    public function getId(): int {
		return $this->id;
	}
	public function getNome(): string {
		return $this->nome;
	}
	public function getDuracao(): int {
		return $this->duracao;
	}
	

    public function setId(int $id): void {
		$this->id = $id;
	}
	public function setNome(string $nome): void {
		$this->nome = $nome;
	}
	public function setDuracao(int $duracao): void {
		$this->duracao = $duracao;
	}
	
}
