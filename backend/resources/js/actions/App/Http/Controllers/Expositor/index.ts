import ExpositorController from './ExpositorController'
import ReposicaoController from './ReposicaoController'
import AjusteController from './AjusteController'
import PrecoController from './PrecoController'
import VendaDoExpositorController from './VendaDoExpositorController'

const Expositor = {
    ExpositorController: Object.assign(ExpositorController, ExpositorController),
    ReposicaoController: Object.assign(ReposicaoController, ReposicaoController),
    AjusteController: Object.assign(AjusteController, AjusteController),
    PrecoController: Object.assign(PrecoController, PrecoController),
    VendaDoExpositorController: Object.assign(VendaDoExpositorController, VendaDoExpositorController),
}

export default Expositor