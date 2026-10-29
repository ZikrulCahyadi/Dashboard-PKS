export interface KpiCardData {
  id: string;
  nama: string;
  komoditas: 'CPO' | 'Kernel';
  nilai: number;
  standar: number;
  operator: string;
  satuan: string;
  isGood: boolean;
}

export interface KpiCompositionProps {
  title: string;
  subtitle: string;
  cards: KpiCardData[];
}
