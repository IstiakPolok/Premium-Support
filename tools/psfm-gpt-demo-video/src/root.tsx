import React from 'react';
import {Composition} from 'remotion';
import {PSFMGPTDemo} from './video';

export const Root: React.FC = () => {
  return (
    <Composition
      id="PSFMGPTDemo"
      component={PSFMGPTDemo}
      durationInFrames={4500}
      fps={30}
      width={1920}
      height={1080}
    />
  );
};
