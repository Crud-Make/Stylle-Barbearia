import AgendaController from './AgendaController'
import RemarcacaoController from './RemarcacaoController'

const Agenda = {
    AgendaController: Object.assign(AgendaController, AgendaController),
    RemarcacaoController: Object.assign(RemarcacaoController, RemarcacaoController),
}

export default Agenda