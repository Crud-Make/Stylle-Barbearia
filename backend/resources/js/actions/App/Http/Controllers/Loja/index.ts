import LojaController from './LojaController'
import EstoqueDaLojaController from './EstoqueDaLojaController'
import VendaDaLojaController from './VendaDaLojaController'

const Loja = {
    LojaController: Object.assign(LojaController, LojaController),
    EstoqueDaLojaController: Object.assign(EstoqueDaLojaController, EstoqueDaLojaController),
    VendaDaLojaController: Object.assign(VendaDaLojaController, VendaDaLojaController),
}

export default Loja