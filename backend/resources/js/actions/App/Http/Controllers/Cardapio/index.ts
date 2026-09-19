import CardapioController from './CardapioController'
import EscolhaDeCorteController from './EscolhaDeCorteController'

const Cardapio = {
    CardapioController: Object.assign(CardapioController, CardapioController),
    EscolhaDeCorteController: Object.assign(EscolhaDeCorteController, EscolhaDeCorteController),
}

export default Cardapio