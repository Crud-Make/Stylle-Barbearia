import ServicoController from './ServicoController'
import ClienteController from './ClienteController'
import ProfissionalController from './ProfissionalController'
import JornadaController from './JornadaController'
import PedidoDeAcessoController from './PedidoDeAcessoController'
import AguardandoLiberacaoController from './AguardandoLiberacaoController'

const Cadastros = {
    ServicoController: Object.assign(ServicoController, ServicoController),
    ClienteController: Object.assign(ClienteController, ClienteController),
    ProfissionalController: Object.assign(ProfissionalController, ProfissionalController),
    JornadaController: Object.assign(JornadaController, JornadaController),
    PedidoDeAcessoController: Object.assign(PedidoDeAcessoController, PedidoDeAcessoController),
    AguardandoLiberacaoController: Object.assign(AguardandoLiberacaoController, AguardandoLiberacaoController),
}

export default Cadastros