import CaixaController from './CaixaController'
import SaidaController from './SaidaController'
import AtendimentoController from './AtendimentoController'

const Caixa = {
    CaixaController: Object.assign(CaixaController, CaixaController),
    SaidaController: Object.assign(SaidaController, SaidaController),
    AtendimentoController: Object.assign(AtendimentoController, AtendimentoController),
}

export default Caixa