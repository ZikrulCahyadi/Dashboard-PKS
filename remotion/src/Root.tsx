import React from 'react';
import { Composition } from 'remotion';
import { KpiCardsComposition } from './KpiCardsComposition';
import { KpiCardData } from './types';

const defaultCards: KpiCardData[] = [
  { id: 'cpo_ffa', nama: 'FFA CPO', komoditas: 'CPO', nilai: 3.52, standar: 3.50, operator: '≤', satuan: '%', isGood: false },
  { id: 'cpo_moisture', nama: 'Moisture CPO', komoditas: 'CPO', nilai: 0.33, standar: 0.35, operator: '≤', satuan: '%', isGood: true },
  { id: 'cpo_dirt', nama: 'Dirt CPO', komoditas: 'CPO', nilai: 0.03, standar: 0.05, operator: '≤', satuan: '%', isGood: true },
  { id: 'kernel_ffa', nama: 'FFA Kernel', komoditas: 'Kernel', nilai: 1.19, standar: 1.00, operator: '≤', satuan: '%', isGood: false },
  { id: 'kernel_moisture', nama: 'Moisture Kernel', komoditas: 'Kernel', nilai: 5.81, standar: 6.50, operator: '≤', satuan: '%', isGood: true },
  { id: 'kernel_dirt', nama: 'Dirt Kernel', komoditas: 'Kernel', nilai: 5.48, standar: 6.50, operator: '≤', satuan: '%', isGood: true },
  { id: 'kernel_broken', nama: 'Broken Kernel', komoditas: 'Kernel', nilai: 38.23, standar: 15.00, operator: '≤', satuan: '%', isGood: false },
];

export const RemotionRoot: React.FC = () => {
  return (
    <>
      <Composition
        id="KpiCards"
        component={KpiCardsComposition}
        durationInFrames={180} // 3 seconds at 60fps
        fps={60}
        width={1920}
        height={1080}
        defaultProps={{
          title: 'Ringkasan Mutu Produksi',
          subtitle: 'Rata-Rata Tertimbang s.d. 20 September 2026 (18 Hari Olah)',
          cards: defaultCards,
        }}
      />
    </>
  );
};
