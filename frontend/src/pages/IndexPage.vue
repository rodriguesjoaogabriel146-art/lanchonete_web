<template>
  <q-page class="q-pa-md">
    <div class="row justify-center q-col-gutter-md">
      <div v-for="pedido in pedidos" :key="pedido.id" class="col-12 col-md-4">
        <q-card class="q-pa-md">
          <q-card-section>
            <div class="text-subtitle2">Número Pedido: {{ pedido.id }}</div>
            <div class="text-h6">Cliente: {{ pedido.cliente }}</div>
            <div class="text-h7">Endereço: {{ pedido.endereco }}</div>
            <div class="text-h7">Telefone: {{ formatTelefone(pedido.telefone) }}</div>

            <q-select
              dense
              outlined
              hide-dropdown-icon
              :options="status.map(s => ({ label: s.name, value: s.id }))"
              v-model="statusSelecionados[pedido.id]"
              @update:model-value="val => salvarStatus(pedido.id)"
              class="q-mt-sm"
              style="max-width: 200px"
              emit-value
              map-options
            >
            </q-select>
          </q-card-section>

          <q-separator />

          <q-card-section>
            <div class="text-subtitle1 q-mb-sm">Itens do Pedido:</div>
            <q-list bordered padding>
              <q-item v-for="item in pedido.itens" :key="item.id" dense>
                <q-item-section>
                  <div>{{ item.produto }}</div>
                  <div class="text-caption">Quantidade: {{ item.qtd }}</div>
                </q-item-section>
                <q-item-section side class="text-right" style="min-width: 80px;">
                  R$ {{ parseFloat(item.preco).toFixed(2) }}
                </q-item-section>
              </q-item>
            </q-list>
          </q-card-section>

          <q-separator />

          <q-card-section class="text-right">
            <div class="text-h6">Total: R$ {{ parseFloat(pedido.total).toFixed(2) }}</div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted, reactive } from 'vue'
import { useQuasar } from 'quasar'
import PedidosRepository from 'src/repository/PedidosRepository'
import StatusRepository from 'src/repository/StatusRepository'

const $q = useQuasar()

const pedidos = ref([])
const status = ref([])
const statusSelecionados = reactive({})

async function fetchPedidos() {
  try {
    const response = await PedidosRepository.getAll()
    pedidos.value = response.data

    pedidos.value.forEach(pedido => {
      statusSelecionados[pedido.id] = pedido.status?.id ?? null
    })
  } catch (error) {
    console.error('Erro ao buscar pedidos:', error)
    $q.notify({
      type: 'negative',
      message: 'Erro ao buscar pedidos.'
    })
  }
}

async function fetchStatus() {
  try {
    const response = await StatusRepository.index()
    status.value = response.data
  } catch (error) {
    console.error('Erro ao buscar status:', error)
    $q.notify({
      type: 'negative',
      message: 'Erro ao buscar status.'
    })
  }
}

async function salvarStatus(pedidoId) {
  try {
    const novoStatusId = statusSelecionados[pedidoId]
    await PedidosRepository.update(pedidoId, { status_id: novoStatusId })

    const pedido = pedidos.value.find(p => p.id === pedidoId)
    if (pedido) {
      pedido.status = status.value.find(s => s.id === novoStatusId) || null
    }

    $q.notify({
      type: 'positive',
      message: `Status do pedido #${pedidoId} atualizado com sucesso!`
    })

  } catch (error) {
    console.error('Erro ao salvar status:', error)

    const pedido = pedidos.value.find(p => p.id === pedidoId)
    statusSelecionados[pedidoId] = pedido?.status?.id ?? null

    $q.notify({
      type: 'negative',
      message: `Erro ao atualizar status do pedido #${pedidoId}.`
    })
  }
}

function formatTelefone(telefone) {
  if (!telefone) return ''

  const digits = telefone.replace(/\D/g, '')

  if (digits.length === 13) {
    return digits.replace(/(\d{2})(\d{2})(\d{5})(\d{4})/, '+$1 ($2) $3-$4')
  }

  if (digits.length === 11) {
    return digits.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3')
  }

  if (digits.length === 10) {
    return digits.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3')
  }

  if (digits.length === 8) {
    return digits.replace(/(\d{4})(\d{4})/, '$1-$2')
  }

  return telefone
}


onMounted(() => {
  fetchPedidos()
  fetchStatus()
})
</script>

