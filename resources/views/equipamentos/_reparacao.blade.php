<x-escolha nome="local" rotulo="Onde é reparado" :opcoes="\App\Support\Rotulo::lista(\App\Models\Reparacao::LOCAIS)" required />
<div data-visivel-se="local=externo"><x-campo nome="empresa" rotulo="Empresa que repara" maxlength="255" required /></div>
<x-area nome="avaria" rotulo="Avaria" required />
<x-campo nome="enviado_em" rotulo="Data de envio" tipo="date" :valor="now('Europe/Lisbon')->toDateString()" :max="now('Europe/Lisbon')->toDateString()" required />
<x-campo nome="previsto_em" rotulo="Data prevista de conclusão (opcional)" tipo="date" />
