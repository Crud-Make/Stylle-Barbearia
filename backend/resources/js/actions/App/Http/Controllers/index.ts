import Painel from './Painel'
import Cadastros from './Cadastros'
import Agenda from './Agenda'
import Agendar from './Agendar'
import Cardapio from './Cardapio'
import Caixa from './Caixa'
import Combos from './Combos'
import Expositor from './Expositor'
import Loja from './Loja'
import Settings from './Settings'

const Controllers = {
    Painel: Object.assign(Painel, Painel),
    Cadastros: Object.assign(Cadastros, Cadastros),
    Agenda: Object.assign(Agenda, Agenda),
    Agendar: Object.assign(Agendar, Agendar),
    Cardapio: Object.assign(Cardapio, Cardapio),
    Caixa: Object.assign(Caixa, Caixa),
    Combos: Object.assign(Combos, Combos),
    Expositor: Object.assign(Expositor, Expositor),
    Loja: Object.assign(Loja, Loja),
    Settings: Object.assign(Settings, Settings),
}

export default Controllers